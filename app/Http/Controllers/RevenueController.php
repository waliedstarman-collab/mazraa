<?php

namespace App\Http\Controllers;

use App\Models\Revenue;
use App\Models\RevenueAttachment;
use App\Models\Season;
use App\Models\Sector;
use App\Models\InventoryItem;
use App\Models\InventoryMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RevenueController extends Controller
{
    public function index(Request $request)
    {
        $query = Revenue::with(['season', 'sector'])->latest('revenue_date');
        if ($request->filled('from')) $query->whereDate('revenue_date', '>=', $request->from);
        if ($request->filled('to')) $query->whereDate('revenue_date', '<=', $request->to);

        $revenues = $query->paginate(20)->withQueryString();
        $total = Revenue::sum('amount');

        return view('revenues.index', compact('revenues', 'total'));
    }

    public function create()
    {
        $seasons = Season::latest()->get();
        $sectors = Sector::with('season')->latest()->get();
        $inventoryItems = InventoryItem::all(); // لربط البيع بالمخزن
        return view('revenues.create', compact('seasons', 'sectors', 'inventoryItems'));
    }

    public function store(Request $request)
    {
        $data = $this->validateRevenue($request);
        $inventoryItemId = $data['inventory_item_id'] ?? null;
        $inventoryQuantity = isset($data['inventory_quantity']) ? (float) $data['inventory_quantity'] : null;
        unset($data['inventory_item_id'], $data['inventory_quantity']);

        DB::transaction(function () use ($request, $data, $inventoryItemId, $inventoryQuantity) {
            $data['client_id'] = (string) Str::ulid();
            $revenue = Revenue::create($data);
            $this->saveAttachments($request, $revenue);

            if ($inventoryItemId && $inventoryQuantity !== null) {
                $item = InventoryItem::whereKey($inventoryItemId)->lockForUpdate()->firstOrFail();

                if ($inventoryQuantity > (float) $item->current_quantity) {
                    throw ValidationException::withMessages([
                        'inventory_quantity' => 'الكمية المباعة أكبر من الرصيد المتاح في المخزن.',
                    ]);
                }

                $unitPrice = (float) $data['amount'] / $inventoryQuantity;

                InventoryMovement::create([
                    'inventory_item_id' => $item->id,
                    'season_id' => $data['season_id'] ?? null,
                    'sector_id' => $data['sector_id'] ?? null,
                    'direction' => 'out',
                    'movement_date' => $data['revenue_date'],
                    'quantity' => $inventoryQuantity,
                    'unit_price' => $unitPrice,
                    'total_price' => $data['amount'],
                    'reason' => 'بيع مرتبط بالإيراد: ' . $data['description'],
                    'client_id' => (string) Str::ulid(),
                ]);

                $item->current_quantity = (float) $item->current_quantity - $inventoryQuantity;
                $item->save();
            }
        });

        return redirect()->route('revenues.index')->with('success', 'تم إضافة الإيراد بنجاح' . ($inventoryItemId ? ' وتحديث المخزن' : ''));
    }

    public function edit(Revenue $revenue)
    {
        $seasons = Season::latest()->get();
        $sectors = Sector::with('season')->latest()->get();
        $inventoryItems = InventoryItem::all();
        $revenue->load('attachments');
        return view('revenues.edit', compact('revenue', 'seasons', 'sectors', 'inventoryItems'));
    }

    public function update(Request $request, Revenue $revenue)
    {
        $data = $this->validateRevenue($request);
        $revenue->update($data);
        $this->saveAttachments($request, $revenue);
        return redirect()->route('revenues.index')->with('success', 'تم تحديث الإيراد');
    }

    public function destroy(Revenue $revenue)
    {
        foreach ($revenue->attachments as $att) {
            Storage::disk('public')->delete($att->file_path);
        }
        $revenue->delete();
        return redirect()->route('revenues.index')->with('success', 'تم حذف الإيراد');
    }

    // ==================== دالة تصدير الإكسل ====================
    public function export(Request $request)
    {
        $query = Revenue::with(['season', 'sector'])->latest('revenue_date');
        if ($request->filled('from')) $query->whereDate('revenue_date', '>=', $request->from);
        if ($request->filled('to')) $query->whereDate('revenue_date', '<=', $request->to);
        $revenues = $query->get();

        $filename = 'revenues_' . now()->format('Y-m-d_H-i') . '.xls';

        $html = '<html dir="rtl" lang="ar"><head><meta charset="UTF-8"></head><body>';
        $html .= '<table border="1" cellpadding="5" cellspacing="0" style="text-align:right; font-family: Arial;">';
        $html .= '<thead><tr style="background-color:#f3f4f6; font-weight:bold;">
            <th>التاريخ</th>
            <th>النوع</th>
            <th>البيان</th>
            <th>المبلغ (أوقية)</th>
            <th>العميل</th>
            <th>طريقة الاستلام</th>
            <th>الحالة</th>
        </tr></thead><tbody>';

        foreach ($revenues as $rev) {
            $type = $rev->type === 'crop_sale' ? 'بيع محصول' : 'أخرى';
            $payment = $rev->payment_method === 'cash' ? 'نقدي' : ($rev->payment_method === 'bank' ? 'بنكي' : 'آجل');
            $status = $rev->is_received ? 'مستلم' : 'غير مستلم';
            $amount = number_format($rev->amount, 2);
            
            $html .= "<tr>
                <td>{$rev->revenue_date->format('Y-m-d')}</td>
                <td>{$type}</td>
                <td>{$rev->description}</td>
                <td>{$amount}</td>
                <td>{$rev->customer_name}</td>
                <td>{$payment}</td>
                <td>{$status}</td>
            </tr>";
        }
        $html .= '</tbody></table></body></html>';

        return response($html)
            ->header('Content-Type', 'application/vnd.ms-excel; charset=UTF-8')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    private function validateRevenue(Request $request): array
    {
        $data = $request->validate([
            'type' => 'required|in:crop_sale,other',
            'season_id' => 'nullable|exists:seasons,id',
            'sector_id' => 'nullable|exists:sectors,id',
            'revenue_date' => 'required|date',
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'customer_name' => 'nullable|string|max:255',
            'payment_method' => 'required|in:cash,bank,credit',
            'notes' => 'nullable|string',
            'inventory_item_id' => 'nullable|required_with:inventory_quantity|exists:inventory_items,id',
            'inventory_quantity' => 'nullable|required_with:inventory_item_id|numeric|min:0.001',
            'attachments' => 'nullable|array',
            'attachments.*' => 'file|max:5120|mimes:jpg,jpeg,png,pdf,webp',
        ]);
        $data['currency'] = 'MRU';
        $data['is_received'] = $request->boolean('is_received');
        return $data;
    }

    private function saveAttachments(Request $request, Revenue $revenue): void
    {
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('revenues', 'public');
                RevenueAttachment::create([
                    'revenue_id' => $revenue->id,
                    'file_path' => $path,
                    'file_name' => $file->getClientOriginalName(),
                    'mime_type' => $file->getMimeType(),
                    'size_bytes' => $file->getSize(),
                ]);
            }
        }
    }
}
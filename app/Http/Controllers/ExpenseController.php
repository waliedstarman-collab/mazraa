<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\ExpenseAttachment;
use App\Models\ExpenseCategory;
use App\Models\Season;
use App\Models\Sector;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use App\Models\InventoryItem;
use App\Models\InventoryMovement;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $query = Expense::with(['category', 'season', 'sector'])->latest('expense_date');

        if ($request->filled('type')) $query->where('type', $request->type);
        if ($request->filled('category_id')) $query->where('expense_category_id', $request->category_id);
        if ($request->filled('from')) $query->whereDate('expense_date', '>=', $request->from);
        if ($request->filled('to')) $query->whereDate('expense_date', '<=', $request->to);

        $expenses = $query->paginate(20)->withQueryString();
        $categories = ExpenseCategory::active()->get();
        $totalCapital = Expense::where('type', 'capital')->sum('amount');
        $totalSeason = Expense::where('type', 'season')->sum('amount');

        return view('expenses.index', compact('expenses', 'categories', 'totalCapital', 'totalSeason'));
    }

    public function create()
    {
        $categories = ExpenseCategory::active()->get()->groupBy('type');
        $seasons = Season::latest()->get();
        $sectors = Sector::with('season')->latest()->get();
        $inventoryItems = InventoryItem::all();
        return view('expenses.create', compact('categories', 'seasons', 'sectors', 'inventoryItems'));
    }

    public function store(Request $request)
    {
        $data = $this->validateExpense($request);
        $inventoryItemId = $data['inventory_item_id'] ?? null;
        $inventoryQuantity = isset($data['inventory_quantity']) ? (float) $data['inventory_quantity'] : null;
        unset($data['inventory_item_id'], $data['inventory_quantity']);

        DB::transaction(function () use ($request, $data, $inventoryItemId, $inventoryQuantity) {
            $data['client_id'] = (string) Str::ulid();
            $expense = Expense::create($data);
            $this->saveAttachments($request, $expense);

            if ($inventoryItemId && $inventoryQuantity !== null) {
                $item = InventoryItem::whereKey($inventoryItemId)->lockForUpdate()->firstOrFail();
                $unitPrice = (float) $data['amount'] / $inventoryQuantity;

                InventoryMovement::create([
                    'inventory_item_id' => $item->id,
                    'season_id' => $data['season_id'] ?? null,
                    'sector_id' => $data['sector_id'] ?? null,
                    'expense_id' => $expense->id,
                    'direction' => 'in',
                    'movement_date' => $data['expense_date'],
                    'quantity' => $inventoryQuantity,
                    'unit_price' => $unitPrice,
                    'total_price' => $data['amount'],
                    'reason' => 'شراء مرتبط بالمصروف: ' . $data['description'],
                    'client_id' => (string) Str::ulid(),
                ]);

                $newTotalQuantity = (float) $item->current_quantity + $inventoryQuantity;
                $currentValue = (float) $item->current_quantity * (float) $item->avg_unit_price;
                $item->avg_unit_price = ($currentValue + (float) $data['amount']) / $newTotalQuantity;
                $item->current_quantity = $newTotalQuantity;
                $item->save();
            }
        });

        return redirect()->route('expenses.index')->with('success', 'تم إضافة المصروف بنجاح' . ($inventoryItemId ? ' وتحديث المخزن' : ''));
    }

        public function show(Expense $expense)
    {
        $expense->load(['category', 'season', 'sector', 'attachments']);
        return view('expenses.show', compact('expense'));
    }

    public function edit(Expense $expense)
    {
        $categories = ExpenseCategory::active()->get()->groupBy('type');
        $seasons = Season::latest()->get();
        $sectors = Sector::with('season')->latest()->get();
        $inventoryItems = InventoryItem::all(); // تم إضافتها هنا لتجنب الخطأ
        $expense->load('attachments');
        return view('expenses.edit', compact('expense', 'categories', 'seasons', 'sectors', 'inventoryItems'));
    }

    public function update(Request $request, Expense $expense)
    {
        $data = $this->validateExpense($request);
        $expense->update($data);
        $this->saveAttachments($request, $expense);

        return redirect()->route('expenses.index')->with('success', 'تم تحديث المصروف');
    }

    public function destroy(Expense $expense)
    {
        foreach ($expense->attachments as $att) {
            Storage::disk('public')->delete($att->file_path);
        }
        $expense->delete();
        return redirect()->route('expenses.index')->with('success', 'تم حذف المصروف');
    }

    public function destroyAttachment(ExpenseAttachment $attachment)
    {
        Storage::disk('public')->delete($attachment->file_path);
        $attachment->delete();
        return back()->with('success', 'تم حذف المرفق');
    }

    public function export(Request $request)
    {
        $query = Expense::with(['category', 'season', 'sector'])->latest('expense_date');

        if ($request->filled('type')) $query->where('type', $request->type);
        if ($request->filled('category_id')) $query->where('expense_category_id', $request->category_id);
        if ($request->filled('from')) $query->whereDate('expense_date', '>=', $request->from);
        if ($request->filled('to')) $query->whereDate('expense_date', '<=', $request->to);

        $expenses = $query->get();
        $filename = 'expenses_' . now()->format('Y-m-d_H-i') . '.xls';

        $html = '<html dir="rtl" lang="ar"><head><meta charset="UTF-8"></head><body>';
        $html .= '<table border="1" cellpadding="5" cellspacing="0" style="text-align:right; font-family: Arial;">';
        $html .= '<thead><tr style="background-color:#f3f4f6; font-weight:bold;">
            <th>التاريخ</th>
            <th>النوع</th>
            <th>الفئة</th>
            <th>البيان</th>
            <th>المبلغ (أوقية)</th>
            <th>المورد</th>
            <th>طريقة الدفع</th>
            <th>الحالة</th>
        </tr></thead><tbody>';

        foreach ($expenses as $exp) {
            $type = $exp->type === 'capital' ? 'تأسيس' : 'موسم';
            $payment = $exp->payment_method === 'cash' ? 'نقدي' : ($exp->payment_method === 'bank' ? 'بنكي' : 'آجل');
            $status = $exp->is_paid ? 'مدفوع' : 'آجل';
            $amount = number_format($exp->amount, 2);
            
            $html .= "<tr>
                <td>{$exp->expense_date->format('Y-m-d')}</td>
                <td>{$type}</td>
                <td>{$exp->category?->name}</td>
                <td>{$exp->description}</td>
                <td>{$amount}</td>
                <td>{$exp->vendor_name}</td>
                <td>{$payment}</td>
                <td>{$status}</td>
            </tr>";
        }
        $html .= '</tbody></table></body></html>';

        return response($html)
            ->header('Content-Type', 'application/vnd.ms-excel; charset=UTF-8')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    private function validateExpense(Request $request): array
    {
        $data = $request->validate([
            'type' => 'required|in:capital,season',
            'expense_category_id' => 'required|exists:expense_categories,id',
            'season_id' => 'nullable|exists:seasons,id',
            'sector_id' => 'nullable|exists:sectors,id',
            'expense_date' => 'required|date',
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'vendor_name' => 'nullable|string|max:255',
            'payment_method' => 'required|in:cash,bank,credit',
            'invoice_number' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
            'inventory_item_id' => 'nullable|required_with:inventory_quantity|exists:inventory_items,id',
            'inventory_quantity' => 'nullable|required_with:inventory_item_id|numeric|min:0.001',
            'attachments' => 'nullable|array',
            'attachments.*' => 'file|max:5120|mimes:jpg,jpeg,png,pdf,webp',
        ]);
        $data['currency'] = 'MRU';
        $data['is_paid'] = $request->boolean('is_paid');
        return $data;
    }

    private function saveAttachments(Request $request, Expense $expense): void
    {
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('expenses', 'public');
                ExpenseAttachment::create([
                    'expense_id' => $expense->id,
                    'file_path' => $path,
                    'file_name' => $file->getClientOriginalName(),
                    'mime_type' => $file->getMimeType(),
                    'size_bytes' => $file->getSize(),
                ]);
            }
        }
    }
}
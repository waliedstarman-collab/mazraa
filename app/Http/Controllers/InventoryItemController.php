<?php

namespace App\Http\Controllers;

use App\Models\InventoryItem;
use App\Models\InventoryMovement;
use App\Models\Season;
use App\Models\Sector;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InventoryItemController extends Controller
{
    public function index()
    {
        $items = InventoryItem::latest()->paginate(15);
        // حساب الأصناف التي وصلت للحد الأدنى
        $lowStockCount = InventoryItem::whereColumn('current_quantity', '<=', 'min_quantity')->count();
        
        return view('inventory.index', compact('items', 'lowStockCount'));
    }

    public function create()
    {
        return view('inventory.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'unit' => 'required|string|max:20',
            'min_quantity' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ]);
        
        $data['client_id'] = (string) Str::ulid();
        InventoryItem::create($data);

        return redirect()->route('inventory.index')->with('success', 'تم إضافة الصنف للمخزن');
    }

    public function show(InventoryItem $inventory)
    {
        $inventory->load(['movements' => function($q) {
            $q->latest('movement_date')->latest('created_at');
        }]);
        $seasons = Season::latest()->get();
        $sectors = Sector::with('season')->latest()->get();

        return view('inventory.show', compact('inventory', 'seasons', 'sectors'));
    }

    public function storeMovement(Request $request, InventoryItem $inventory)
    {
        $data = $request->validate([
            'direction' => 'required|in:in,out',
            'movement_date' => 'required|date',
            'quantity' => 'required|numeric|min:0.001',
            'unit_price' => 'nullable|numeric|min:0',
            'reason' => 'nullable|string|max:255',
            'season_id' => 'nullable|exists:seasons,id',
            'sector_id' => 'nullable|exists:sectors,id',
            'notes' => 'nullable|string',
        ]);

        DB::transaction(function () use ($data, $inventory) {
            $lockedItem = InventoryItem::whereKey($inventory->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            $quantity = (float) $data['quantity'];
            $unitPrice = (float) ($data['unit_price'] ?? 0);

            if ($data['direction'] === 'out' && $quantity > (float) $lockedItem->current_quantity) {
                throw ValidationException::withMessages([
                    'quantity' => 'الكمية المطلوبة أكبر من الرصيد المتاح في المخزن.',
                ]);
            }

            InventoryMovement::create([
                'inventory_item_id' => $lockedItem->id,
                'season_id' => $data['season_id'] ?? null,
                'sector_id' => $data['sector_id'] ?? null,
                'direction' => $data['direction'],
                'movement_date' => $data['movement_date'],
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'total_price' => $quantity * $unitPrice,
                'reason' => $data['reason'] ?? null,
                'notes' => $data['notes'] ?? null,
                'client_id' => (string) Str::ulid(),
            ]);

            if ($data['direction'] === 'in') {
                $newTotalQuantity = (float) $lockedItem->current_quantity + $quantity;
                if ($unitPrice > 0) {
                    $currentValue = (float) $lockedItem->current_quantity * (float) $lockedItem->avg_unit_price;
                    $newValue = $quantity * $unitPrice;
                    $lockedItem->avg_unit_price = ($currentValue + $newValue) / $newTotalQuantity;
                }
                $lockedItem->current_quantity = $newTotalQuantity;
            } else {
                $lockedItem->current_quantity = (float) $lockedItem->current_quantity - $quantity;
            }

            $lockedItem->save();
        });

        return redirect()->route('inventory.show', $inventory)->with('success', 'تم تسجيل الحركة وتحديث الرصيد');
    }

        public function export()
    {
        $items = InventoryItem::latest()->get();
        $filename = 'inventory_' . now()->format('Y-m-d_H-i') . '.xls';

        $html = '<html dir="rtl" lang="ar"><head><meta charset="UTF-8"></head><body>';
        $html .= '<table border="1" cellpadding="5" cellspacing="0" style="text-align:right; font-family: Arial;">';
        $html .= '<thead><tr style="background-color:#f3f4f6; font-weight:bold;">
            <th>اسم الصنف</th>
            <th>الفئة</th>
            <th>الرصيد الحالي</th>
            <th>الوحدة</th>
            <th>متوسط سعر الوحدة (أوقية)</th>
        </tr></thead><tbody>';

        foreach ($items as $item) {
            $qty = number_format($item->current_quantity, 3);
            $price = number_format($item->avg_unit_price, 2);
            $html .= "<tr>
                <td>{$item->name}</td>
                <td>{$item->category}</td>
                <td>{$qty}</td>
                <td>{$item->unit}</td>
                <td>{$price}</td>
            </tr>";
        }
        $html .= '</tbody></table></body></html>';

        return response($html)
            ->header('Content-Type', 'application/vnd.ms-excel; charset=UTF-8')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }
}
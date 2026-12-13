<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use App\Models\BudgetItem;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\Season;
use Illuminate\Http\Request;

class BudgetController extends Controller
{
    public function index(Request $request)
    {
        $seasons = Season::latest()->get();
        $activeSeasonId = $request->filled('season_id') ? $request->season_id : ($seasons->firstWhere('status', 'active')?->id ?? $seasons->first()?->id);
        
        // تحديد نوع الموازنة (موسم أو تأسيس)
        $type = $request->input('type', 'season');
        if (!in_array($type, ['season', 'capital'])) {
            $type = 'season';
        }

        if (!$activeSeasonId) {
            return redirect()->route('dashboard')->with('error', 'يجب إنشاء موسم أولاً قبل وضع الموازنة.');
        }

        $season = Season::find($activeSeasonId);

        // جلب أو إنشاء موازنة لهذا النوع
        $budget = Budget::firstOrCreate(
            ['season_id' => $activeSeasonId, 'type' => $type],
            ['name' => ($type === 'capital' ? 'موازنة التأسيس - ' : 'موازنة الموسم - ') . $season->name, 'total_planned' => 0, 'total_actual' => 0]
        );

        $items = $budget->items;
        $totalPlanned = 0;
        $totalActual = 0;

        foreach ($items as $item) {
            // حساب الفعلي بناءً على النوع
            $actual = Expense::where('season_id', $activeSeasonId)
                ->where('expense_category_id', $item->expense_category_id)
                ->where('type', $type) 
                ->sum('amount');
                
            $item->actual_amount = $actual;
            $item->save();
            
            $totalPlanned += $item->planned_amount;
            $totalActual += $actual;
        }

        $budget->total_planned = $totalPlanned;
        $budget->total_actual = $totalActual;
        $budget->save();

        // جلب الفئات التابعة للنوع المختار فقط
        $categories = ExpenseCategory::where('type', $type)->active()->get();

        return view('budgets.index', compact('seasons', 'season', 'budget', 'items', 'categories', 'totalPlanned', 'totalActual', 'type'));
    }

    public function storeItem(Request $request, Budget $budget)
    {
        $data = $request->validate([
            'expense_category_id' => 'required|exists:expense_categories,id',
            'planned_amount' => 'required|numeric|min:0',
        ]);

        $category = ExpenseCategory::find($data['expense_category_id']);

        $exists = BudgetItem::where('budget_id', $budget->id)
            ->where('expense_category_id', $category->id)
            ->exists();

        if ($exists) {
            return back()->with('error', 'هذا البند موجود بالفعل في الموازنة.');
        }

        BudgetItem::create([
            'budget_id' => $budget->id,
            'expense_category_id' => $category->id,
            'name' => $category->name,
            'planned_amount' => $data['planned_amount'],
            'actual_amount' => 0,
        ]);

        return redirect()->route('budgets.index', ['season_id' => $budget->season_id, 'type' => $budget->type])->with('success', 'تمت إضافة البند للموازنة');
    }

    public function updateItem(Request $request, BudgetItem $item)
    {
        $request->validate(['planned_amount' => 'required|numeric|min:0']);
        $item->update(['planned_amount' => $request->planned_amount]);
        return redirect()->route('budgets.index', ['season_id' => $item->budget->season_id, 'type' => $item->budget->type])->with('success', 'تم تحديث المبلغ المخطط');
    }

    public function destroyItem(BudgetItem $item)
    {
        $seasonId = $item->budget->season_id;
        $type = $item->budget->type;
        $item->delete();
        return redirect()->route('budgets.index', ['season_id' => $seasonId, 'type' => $type])->with('success', 'تم حذف البند');
    }

    public function export(Request $request)
    {
        $seasonId = $request->input('season_id');
        $type = $request->input('type', 'season');
        
        $budget = Budget::where('season_id', $seasonId)->where('type', $type)->first();
        
        if (!$budget) {
            return back()->with('error', 'لا توجد موازنة لهذا النوع');
        }

        $items = $budget->items;
        $filename = 'budget_' . $type . '_' . now()->format('Y-m-d_H-i') . '.xls';

        $html = '<html dir="rtl" lang="ar"><head><meta charset="UTF-8"></head><body>';
        $html .= '<table border="1" cellpadding="5" cellspacing="0" style="text-align:right; font-family: Arial;">';
        $html .= '<thead><tr style="background-color:#f3f4f6; font-weight:bold;">
            <th>البند</th><th>المخطط (أوقية)</th><th>الفعلي (أوقية)</th><th>الفرق</th><th>نسبة الاستهلاك</th>
        </tr></thead><tbody>';

        foreach ($items as $item) {
            $diff = $item->planned_amount - $item->actual_amount;
            $percent = $item->planned_amount > 0 ? round(($item->actual_amount / $item->planned_amount) * 100) : 0;
            $html .= "<tr>
                <td>{$item->name}</td>
                <td>" . number_format($item->planned_amount, 2) . "</td>
                <td>" . number_format($item->actual_amount, 2) . "</td>
                <td>" . number_format($diff, 2) . "</td>
                <td>{$percent}%</td>
            </tr>";
        }
        $html .= '</tbody></table></body></html>';

        return response($html)
            ->header('Content-Type', 'application/vnd.ms-excel; charset=UTF-8')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }
}
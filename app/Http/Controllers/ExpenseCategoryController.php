<?php

namespace App\Http\Controllers;

use App\Models\ExpenseCategory;
use Illuminate\Http\Request;

class ExpenseCategoryController extends Controller
{
    public function index()
    {
        $categories = ExpenseCategory::orderBy('type')->orderBy('id')->get();
        return view('categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:expense_categories,name',
            'type' => 'required|in:capital,season',
        ]);
        
        $data['is_active'] = true;
        $data['sort_order'] = 99; // قيمة افتراضية
        ExpenseCategory::create($data);
        
        return back()->with('success', 'تم إضافة الفئة بنجاح');
    }

    public function update(Request $request, ExpenseCategory $category)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:expense_categories,name,' . $category->id,
            'type' => 'required|in:capital,season',
            'is_active' => 'boolean',
        ]);

        $category->update($data);
        return back()->with('success', 'تم تحديث الفئة بنجاح');
    }

    public function destroy(ExpenseCategory $category)
    {
        $category->delete();
        return back()->with('success', 'تم حذف الفئة');
    }
}
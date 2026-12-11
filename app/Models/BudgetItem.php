<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class BudgetItem extends Model
{
    use HasUlids;
    protected $fillable = ['budget_id', 'expense_category_id', 'name', 'planned_amount', 'actual_amount', 'notes'];
    protected $casts = ['planned_amount' => 'decimal:2', 'actual_amount' => 'decimal:2'];
    
    public function budget() { return $this->belongsTo(Budget::class); }
    public function category() { return $this->belongsTo(ExpenseCategory::class, 'expense_category_id'); }
}
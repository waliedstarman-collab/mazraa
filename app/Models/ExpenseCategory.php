<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ExpenseCategory extends Model
{
    use HasFactory, HasUlids, SoftDeletes;

    protected $fillable = ['name', 'type', 'icon', 'sort_order', 'is_active'];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function expenses() { return $this->hasMany(Expense::class); }
    public function budgetItems() { return $this->hasMany(BudgetItem::class); }

    public function scopeCapital($q) { return $q->where('type', 'capital'); }
    public function scopeSeason($q) { return $q->where('type', 'season'); }
    public function scopeActive($q) { return $q->where('is_active', true)->orderBy('sort_order'); }
}
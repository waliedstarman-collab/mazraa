<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Expense extends Model
{
    use HasFactory, HasUlids, SoftDeletes;

    protected $fillable = [
        'season_id', 'sector_id', 'expense_category_id', 'type', 'expense_date',
        'description', 'amount', 'currency', 'vendor_name', 'payment_method',
        'invoice_number', 'is_paid', 'notes', 'client_id',
    ];

    protected $casts = [
        'expense_date' => 'date',
        'amount' => 'decimal:2',
        'is_paid' => 'boolean',
    ];

    public function season() { return $this->belongsTo(Season::class); }
    public function sector() { return $this->belongsTo(Sector::class); }
    public function category() { return $this->belongsTo(ExpenseCategory::class, 'expense_category_id'); }
    public function attachments() { return $this->hasMany(ExpenseAttachment::class); }
    public function payable() { return $this->hasOne(Payable::class); }

    public function scopeCapital($q) { return $q->where('type', 'capital'); }
    public function scopeSeason($q) { return $q->where('type', 'season'); }
    public function scopePaid($q) { return $q->where('is_paid', true); }
    public function scopeUnpaid($q) { return $q->where('is_paid', false); }
}
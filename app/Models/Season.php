<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Season extends Model
{
    use HasFactory, HasUlids, SoftDeletes;

    protected $fillable = ['name', 'start_date', 'end_date', 'status', 'notes'];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function sectors() { return $this->hasMany(Sector::class); }
    public function expenses() { return $this->hasMany(Expense::class); }
    public function revenues() { return $this->hasMany(Revenue::class); }
    public function budgets() { return $this->hasMany(Budget::class); }
    public function workProgress() { return $this->hasMany(WorkProgress::class); }

    public function scopeActive($q) { return $q->where('status', 'active'); }
}
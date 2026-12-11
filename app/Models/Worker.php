<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Worker extends Model
{
    use HasFactory, HasUlids, SoftDeletes;

    protected $fillable = [
        'name', 'phone', 'job_title', 'monthly_salary',
        'joining_date', 'leaving_date', 'status', 'notes', 'client_id'
    ];

    protected $casts = [
        'monthly_salary' => 'decimal:2',
        'joining_date' => 'date',
        'leaving_date' => 'date',
    ];

    public function advances() { return $this->hasMany(WorkerAdvance::class); }
    public function payments() { return $this->hasMany(WorkerPayment::class); }
}
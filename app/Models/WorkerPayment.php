<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class WorkerPayment extends Model
{
    use HasUlids;
    protected $fillable = ['worker_id', 'payment_month', 'base_salary', 'advances_deducted', 'other_deductions', 'bonuses', 'net_paid', 'payment_date', 'notes', 'client_id'];
    protected $casts = ['payment_date' => 'date', 'base_salary' => 'decimal:2', 'net_paid' => 'decimal:2'];
    public function worker() { return $this->belongsTo(Worker::class); }
}
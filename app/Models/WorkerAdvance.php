<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class WorkerAdvance extends Model
{
    use HasUlids;
    protected $fillable = ['worker_id', 'advance_date', 'amount', 'reason', 'deduction_month', 'is_deducted', 'notes', 'client_id'];
    protected $casts = ['advance_date' => 'date', 'amount' => 'decimal:2', 'is_deducted' => 'boolean'];
    public function worker() { return $this->belongsTo(Worker::class); }
}
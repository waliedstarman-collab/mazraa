<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Receivable extends Model
{
    use HasUlids, SoftDeletes;
    protected $fillable = ['season_id', 'debtor_name', 'description', 'total_amount', 'received_amount', 'remaining_amount', 'due_date', 'status', 'notes', 'client_id'];
    protected $casts = ['due_date' => 'date', 'total_amount' => 'decimal:2', 'received_amount' => 'decimal:2', 'remaining_amount' => 'decimal:2'];
    public function season() { return $this->belongsTo(Season::class); }
}
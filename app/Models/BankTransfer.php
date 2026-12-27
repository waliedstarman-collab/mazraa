<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BankTransfer extends Model
{
    use HasUlids, SoftDeletes;

    protected $fillable = [
        'season_id', 'owner_id', 'created_by', 'transfer_date',
        'amount', 'currency', 'reference_number', 'attachment_path',
        'notes', 'client_id',
    ];

    protected $casts = [
        'transfer_date' => 'date',
        'amount' => 'decimal:2',
    ];

    public function owner()   { return $this->belongsTo(User::class, 'owner_id'); }
    public function creator() { return $this->belongsTo(User::class, 'created_by'); }
    public function season()  { return $this->belongsTo(Season::class); }

    public function getAttachmentUrlAttribute(): ?string {
        return $this->attachment_path ? asset('storage/' . $this->attachment_path) : null;
    }
}
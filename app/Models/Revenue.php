<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Revenue extends Model
{
    use HasUlids, SoftDeletes;

    protected $fillable = [
        'season_id',
        'sector_id',
        'type',
        'revenue_date',
        'description',
        'amount',
        'currency',
        'customer_name',
        'payment_method',
        'invoice_number',
        'is_received',
        'notes',
        'client_id',
    ];

    protected $casts = [
        'revenue_date' => 'date',
        'amount' => 'decimal:2',
        'is_received' => 'boolean',
    ];

    public function season()
    {
        return $this->belongsTo(Season::class);
    }

    public function sector()
    {
        return $this->belongsTo(Sector::class);
    }

    public function attachments()
    {
        return $this->hasMany(RevenueAttachment::class);
    }

    public function receivable()
    {
        return $this->hasOne(Receivable::class);
    }
}

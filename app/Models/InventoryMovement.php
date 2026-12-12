<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class InventoryMovement extends Model
{
    use HasUlids;

    protected $fillable = [
        'inventory_item_id',
        'season_id',
        'sector_id',
        'expense_id',
        'direction',
        'movement_date',
        'quantity',
        'unit_price',
        'total_price',
        'reason',
        'notes',
        'client_id',
    ];

    protected $casts = [
        'movement_date' => 'date',
        'quantity' => 'decimal:3',
        'unit_price' => 'decimal:2',
        'total_price' => 'decimal:2',
    ];

    public function item()
    {
        return $this->belongsTo(InventoryItem::class, 'inventory_item_id');
    }

    public function season()
    {
        return $this->belongsTo(Season::class);
    }

    public function sector()
    {
        return $this->belongsTo(Sector::class);
    }

    public function expense()
    {
        return $this->belongsTo(Expense::class);
    }
}

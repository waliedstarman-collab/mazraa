<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InventoryItem extends Model
{
    use HasUlids, SoftDeletes;
    protected $fillable = ['name', 'category', 'unit', 'min_quantity', 'current_quantity', 'avg_unit_price', 'notes', 'client_id'];
    protected $casts = ['min_quantity' => 'decimal:3', 'current_quantity' => 'decimal:3', 'avg_unit_price' => 'decimal:2'];
    
    public function movements() { return $this->hasMany(InventoryMovement::class); }
}
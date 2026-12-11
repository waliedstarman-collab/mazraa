<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Asset extends Model
{
    use HasUlids, SoftDeletes;
    protected $fillable = ['season_id', 'name', 'category', 'purchase_date', 'purchase_cost', 'currency', 'status', 'serial_number', 'notes', 'client_id'];
    protected $casts = ['purchase_date' => 'date', 'purchase_cost' => 'decimal:2'];
    
    public function maintenance() { return $this->hasMany(AssetMaintenance::class); }
    public function season() { return $this->belongsTo(Season::class); }
}
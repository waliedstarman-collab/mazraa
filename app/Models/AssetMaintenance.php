<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class AssetMaintenance extends Model
{
    use HasUlids;
    
    // إخبار Laravel باسم الجدول الصحيح
    protected $table = 'asset_maintenance';

    protected $fillable = ['asset_id', 'expense_id', 'maintenance_date', 'description', 'cost', 'technician', 'notes', 'client_id'];
    protected $casts = ['maintenance_date' => 'date', 'cost' => 'decimal:2'];
    
    public function asset() { return $this->belongsTo(Asset::class); }
}
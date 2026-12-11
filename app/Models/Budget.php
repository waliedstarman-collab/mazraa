<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Budget extends Model
{
    use HasUlids, SoftDeletes;
    protected $fillable = ['season_id', 'name', 'type', 'total_planned', 'total_actual', 'notes'];
    protected $casts = ['total_planned' => 'decimal:2', 'total_actual' => 'decimal:2'];
    
    public function items() { return $this->hasMany(BudgetItem::class); }
    public function season() { return $this->belongsTo(Season::class); }
}
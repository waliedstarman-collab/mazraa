<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Sector extends Model
{
    use HasFactory, HasUlids, SoftDeletes;

    protected $fillable = ['season_id', 'crop_name', 'area_hectares', 'planting_date', 'harvest_date', 'status', 'notes'];

    protected $casts = [
        'area_hectares' => 'decimal:4',
        'planting_date' => 'date',
        'harvest_date' => 'date',
    ];

    public function season() { return $this->belongsTo(Season::class); }
    public function expenses() { return $this->hasMany(Expense::class); }
    public function revenues() { return $this->hasMany(Revenue::class); }
    public function workProgress() { return $this->hasMany(WorkProgress::class); }
}
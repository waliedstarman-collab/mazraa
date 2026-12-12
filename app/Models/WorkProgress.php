<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class WorkProgress extends Model
{
    use HasUlids, SoftDeletes;

    protected $fillable = [
        'season_id',
        'sector_id',
        'progress_date',
        'phase',
        'title',
        'description',
        'progress_percent',
        'status',
        'client_id',
    ];

    protected $casts = [
        'progress_date' => 'date',
        'progress_percent' => 'integer',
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
        return $this->hasMany(WorkProgressAttachment::class);
    }
}

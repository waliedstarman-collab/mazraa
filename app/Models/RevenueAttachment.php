<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class RevenueAttachment extends Model
{
    use HasUlids;

    protected $fillable = [
        'revenue_id',
        'file_path',
        'file_name',
        'mime_type',
        'size_bytes',
    ];

    protected $casts = [
        'size_bytes' => 'integer',
    ];

    public function revenue()
    {
        return $this->belongsTo(Revenue::class);
    }
}

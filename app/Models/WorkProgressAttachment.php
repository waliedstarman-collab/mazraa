<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class WorkProgressAttachment extends Model
{
    use HasUlids;
    protected $fillable = ['work_progress_id', 'file_path', 'file_name', 'mime_type', 'size_bytes'];
    public function workProgress() { return $this->belongsTo(WorkProgress::class); }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class ExpenseAttachment extends Model
{
    use HasUlids;

    protected $fillable = ['expense_id', 'file_path', 'file_name', 'mime_type', 'size_bytes'];

    public function expense() { return $this->belongsTo(Expense::class); }
}
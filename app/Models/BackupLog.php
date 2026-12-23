<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BackupLog extends Model
{
    protected $fillable = ['file', 'size_bytes', 'tables', 'status', 'error'];
}

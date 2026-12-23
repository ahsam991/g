<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ApplicationStatusHistory extends Model
{
    /** The migration creates the singular table name, so Laravel's plural guess must be overridden. */
    protected $table = 'application_status_history';

    protected $fillable = ['application_id', 'changed_by', 'from_status', 'to_status', 'reason'];

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function changedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}

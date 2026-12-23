<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContactLog extends Model
{
    public const CHANNELS = ['call' => 'Call', 'whatsapp' => 'WhatsApp', 'email' => 'Email', 'sms' => 'SMS', 'in_person' => 'In person', 'facebook' => 'Facebook', 'instagram' => 'Instagram', 'other' => 'Other'];

    protected $fillable = ['candidate_id', 'channel', 'direction', 'summary', 'logged_by', 'occurred_at'];

    protected function casts(): array
    {
        return ['occurred_at' => 'datetime'];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'logged_by');
    }
}

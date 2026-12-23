<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** A message in a student's thread. Internal messages are staff notes and are never shown to the student. */
class Message extends Model
{
    protected $fillable = [
        'candidate_id', 'application_id', 'sender_id', 'body', 'is_internal', 'read_by_student_at', 'read_by_staff_at',
    ];

    protected function casts(): array
    {
        return [
            'is_internal' => 'boolean',
            'read_by_student_at' => 'datetime',
            'read_by_staff_at' => 'datetime',
        ];
    }

    public function candidate(): BelongsTo
    {
        return $this->belongsTo(Candidate::class);
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function scopeVisibleToStudent($query)
    {
        return $query->where('is_internal', false);
    }
}

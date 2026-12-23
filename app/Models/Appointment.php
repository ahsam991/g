<?php

namespace App\Models;

use App\Support\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Appointment extends Model
{
    use Auditable;

    public const STATUSES = ['booked', 'completed', 'cancelled'];

    public const MODES = ['online' => 'Online call', 'office' => 'In the office', 'phone' => 'Phone call'];

    protected $fillable = [
        'candidate_id', 'consultant_id', 'starts_at', 'ends_at', 'status', 'mode', 'notes', 'created_by', 'reminded_at',
    ];

    protected function casts(): array
    {
        return ['starts_at' => 'datetime', 'ends_at' => 'datetime', 'reminded_at' => 'datetime'];
    }

    public function candidate(): BelongsTo
    {
        return $this->belongsTo(Candidate::class);
    }

    public function consultant(): BelongsTo
    {
        return $this->belongsTo(User::class, 'consultant_id');
    }

    public function scopeUpcoming($query)
    {
        return $query->where('status', 'booked')->where('starts_at', '>=', now())->orderBy('starts_at');
    }
}

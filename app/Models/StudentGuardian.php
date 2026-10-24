<?php

namespace App\Models;

use App\Support\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentGuardian extends Model
{
    use Auditable;

    public const RELATIONSHIPS = ['mother' => 'Mother', 'father' => 'Father', 'guardian' => 'Guardian', 'sponsor' => 'Sponsor', 'spouse' => 'Spouse', 'other' => 'Other'];

    protected $fillable = ['candidate_id', 'full_name', 'relationship', 'phone', 'email', 'preferred_language', 'is_payer', 'may_contact', 'consent_at'];

    protected function casts(): array
    {
        return ['is_payer' => 'boolean', 'may_contact' => 'boolean', 'consent_at' => 'datetime'];
    }

    public function candidate(): BelongsTo
    {
        return $this->belongsTo(Candidate::class);
    }
}

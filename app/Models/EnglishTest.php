<?php

namespace App\Models;

use App\Support\Auditable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EnglishTest extends Model
{
    use Auditable, HasFactory;

    /** Accepted tests => highest possible overall score. Null means the test has no score. */
    public const TYPES = ['IELTS' => 9, 'UKVI IELTS' => 9, 'TOEFL' => 120, 'PTE' => 90, 'MOI' => null, 'Other' => 999];

    protected $fillable = ['candidate_id', 'candidate_document_id', 'type', 'test_date', 'overall', 'listening', 'reading', 'writing', 'speaking', 'certificate_number'];

    protected function casts(): array
    {
        return [
            'test_date' => 'date',
            'overall' => 'decimal:2',
            'listening' => 'decimal:2',
            'reading' => 'decimal:2',
            'writing' => 'decimal:2',
            'speaking' => 'decimal:2',
        ];
    }

    /** The uploaded certificate that proves this record. */
    public function document(): BelongsTo
    {
        return $this->belongsTo(CandidateDocument::class, 'candidate_document_id');
    }

    public function candidate(): BelongsTo
    {
        return $this->belongsTo(Candidate::class);
    }
}

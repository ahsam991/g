<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Course extends Model
{
    protected $fillable = [
        'name', 'university_id', 'study_level_id', 'subject_id', 'level', 'duration',
        'duration_months', 'tuition_fee', 'currency', 'tuition_fee_gbp', 'ielts_min',
        'gpa_min', 'requirements', 'description', 'active',
    ];

    protected function casts(): array
    {
        return [
            'active' => 'boolean',
            'tuition_fee_gbp' => 'decimal:2',
            'ielts_min' => 'decimal:1',
            'gpa_min' => 'decimal:2',
            'duration_months' => 'integer',
        ];
    }

    public function university(): BelongsTo
    {
        return $this->belongsTo(University::class);
    }

    public function studyLevel(): BelongsTo
    {
        return $this->belongsTo(StudyLevel::class);
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function intakes(): BelongsToMany
    {
        return $this->belongsToMany(Intake::class, 'course_intakes')
            ->withPivot('application_deadline')
            ->withTimestamps();
    }

    /** Documents this course asks every applicant for. */
    public function requiredDocuments(): BelongsToMany
    {
        return $this->belongsToMany(DocumentType::class, 'course_document_types')->withTimestamps()->orderBy('sort_order');
    }

    public function scopeActive($q)
    {
        return $q->where('active', true);
    }

    public function scopeInCountry(Builder $q, ?int $destinationId): Builder
    {
        return $destinationId
            ? $q->whereHas('university', fn ($u) => $u->where('destination_id', $destinationId))
            : $q;
    }

    public function scopeAtLevel(Builder $q, ?int $studyLevelId): Builder
    {
        return $studyLevelId ? $q->where('study_level_id', $studyLevelId) : $q;
    }

    public function scopeWithDeadlinesBetween(Builder $q, CarbonInterface $from, CarbonInterface $to): Builder
    {
        $range = [$from->toDateString(), $to->toDateString()];

        return $q->whereHas('intakes', fn ($i) => $i->whereBetween('course_intakes.application_deadline', $range))
            ->with(['intakes' => fn ($i) => $i->wherePivotBetween('application_deadline', $range)]);
    }

    public function scopeWithIntake(Builder $q, ?int $intakeId): Builder
    {
        return $intakeId
            ? $q->whereHas('intakes', fn ($i) => $i->where('intakes.id', $intakeId))
            : $q;
    }
}

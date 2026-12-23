<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Application extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'uid', 'candidate_id', 'university_id', 'course_id', 'assigned_to',
        'status', 'intake_month', 'intake_year', 'notes',
        'submitted_at', 'decision_at',
    ];

    protected function casts(): array
    {
        return [
            'submitted_at' => 'datetime',
            'decision_at' => 'datetime',
            'intake_year' => 'integer',
        ];
    }

    // Ordered list of all pipeline statuses
    public const STATUSES = [
        'draft', 'profile_check', 'document_pending', 'ready_to_apply',
        'submitted', 'acknowledged', 'under_review', 'interview_required',
        'conditional_offer', 'unconditional_offer', 'deposit_required',
        'deposit_paid', 'cas_requested', 'cas_issued', 'visa_preparation',
        'visa_applied', 'visa_approved', 'enrolled', 'closed',
        'rejected', 'withdrawn', 'visa_refused',
    ];

    public const TERMINAL = ['enrolled', 'closed', 'rejected', 'withdrawn', 'visa_refused'];

    public const STATUS_LABELS = [
        'draft' => 'Draft',
        'profile_check' => 'Profile Check',
        'document_pending' => 'Document Pending',
        'ready_to_apply' => 'Ready to Apply',
        'submitted' => 'Submitted',
        'acknowledged' => 'Acknowledged',
        'under_review' => 'Under Review',
        'interview_required' => 'Interview Required',
        'conditional_offer' => 'Conditional Offer',
        'unconditional_offer' => 'Unconditional Offer',
        'deposit_required' => 'Deposit Required',
        'deposit_paid' => 'Deposit Paid',
        'cas_requested' => 'CAS Requested',
        'cas_issued' => 'CAS Issued',
        'visa_preparation' => 'Visa Preparation',
        'visa_applied' => 'Visa Applied',
        'visa_approved' => 'Visa Approved',
        'enrolled' => 'Enrolled',
        'closed' => 'Closed',
        'rejected' => 'Rejected',
        'withdrawn' => 'Withdrawn',
        'visa_refused' => 'Visa Refused',
    ];

    /** Board columns: the 22 statuses grouped into the stages staff think in. */
    public const STAGES = [
        'Preparing' => ['draft', 'profile_check', 'document_pending', 'ready_to_apply'],
        'Submitted' => ['submitted', 'acknowledged', 'under_review', 'interview_required'],
        'Offer' => ['conditional_offer', 'unconditional_offer', 'deposit_required', 'deposit_paid'],
        'Visa' => ['cas_requested', 'cas_issued', 'visa_preparation', 'visa_applied', 'visa_approved'],
        'Done' => ['enrolled', 'closed'],
        'Stopped' => ['rejected', 'withdrawn', 'visa_refused'],
    ];

    public const STATUS_COLORS = [
        'draft' => 'bg-gray-100 text-gray-600',
        'profile_check' => 'bg-yellow-50 text-yellow-700',
        'document_pending' => 'bg-orange-50 text-orange-700',
        'ready_to_apply' => 'bg-blue-50 text-blue-700',
        'submitted' => 'bg-blue-100 text-blue-800',
        'acknowledged' => 'bg-indigo-50 text-indigo-700',
        'under_review' => 'bg-purple-50 text-purple-700',
        'interview_required' => 'bg-pink-50 text-pink-700',
        'conditional_offer' => 'bg-emerald-50 text-emerald-700',
        'unconditional_offer' => 'bg-green-50 text-green-700',
        'deposit_required' => 'bg-amber-50 text-amber-700',
        'deposit_paid' => 'bg-teal-50 text-teal-700',
        'cas_requested' => 'bg-cyan-50 text-cyan-700',
        'cas_issued' => 'bg-sky-50 text-sky-700',
        'visa_preparation' => 'bg-violet-50 text-violet-700',
        'visa_applied' => 'bg-indigo-100 text-indigo-800',
        'visa_approved' => 'bg-green-100 text-green-800',
        'enrolled' => 'bg-green-200 text-green-900',
        'closed' => 'bg-gray-200 text-gray-700',
        'rejected' => 'bg-red-50 text-red-700',
        'withdrawn' => 'bg-gray-100 text-gray-600',
        'visa_refused' => 'bg-red-100 text-red-800',
    ];

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->status] ?? ucfirst($this->status);
    }

    public function getStatusColorAttribute(): string
    {
        return self::STATUS_COLORS[$this->status] ?? 'bg-gray-100 text-gray-600';
    }

    public function isTerminal(): bool
    {
        return in_array($this->status, self::TERMINAL);
    }

    public function candidate(): BelongsTo
    {
        return $this->belongsTo(Candidate::class);
    }

    public function university(): BelongsTo
    {
        return $this->belongsTo(University::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function consultant(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function statusHistory(): HasMany
    {
        return $this->hasMany(ApplicationStatusHistory::class);
    }

    public function commissions(): HasMany
    {
        return $this->hasMany(Commission::class);
    }

    public function notes(): HasMany
    {
        return $this->hasMany(ApplicationNote::class);
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    public function scopeVisibleTo($query, User $user)
    {
        if ($user->isAdmin()) {
            return $query;
        }
        if ($user->isConsultant()) {
            return $query->where('assigned_to', $user->id);
        }

        return $query->whereRaw('1=0');
    }
}

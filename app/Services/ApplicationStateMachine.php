<?php

namespace App\Services;

use App\Models\Application;
use App\Models\User;
use InvalidArgumentException;

class ApplicationStateMachine
{
    // Allowed transitions for admin (full access)
    private const ADMIN_TRANSITIONS = [
        'draft' => ['profile_check', 'withdrawn'],
        'profile_check' => ['document_pending', 'ready_to_apply', 'rejected', 'withdrawn'],
        'document_pending' => ['ready_to_apply', 'rejected', 'withdrawn'],
        'ready_to_apply' => ['submitted', 'rejected', 'withdrawn'],
        'submitted' => ['acknowledged', 'rejected', 'withdrawn'],
        'acknowledged' => ['under_review', 'withdrawn'],
        'under_review' => ['interview_required', 'conditional_offer', 'unconditional_offer', 'rejected', 'withdrawn'],
        'interview_required' => ['under_review', 'conditional_offer', 'unconditional_offer', 'rejected', 'withdrawn'],
        'conditional_offer' => ['unconditional_offer', 'deposit_required', 'rejected', 'withdrawn'],
        'unconditional_offer' => ['deposit_required', 'rejected', 'withdrawn'],
        'deposit_required' => ['deposit_paid', 'withdrawn'],
        'deposit_paid' => ['cas_requested', 'withdrawn'],
        'cas_requested' => ['cas_issued', 'withdrawn'],
        'cas_issued' => ['visa_preparation', 'withdrawn'],
        'visa_preparation' => ['visa_applied', 'withdrawn'],
        'visa_applied' => ['visa_approved', 'visa_refused', 'withdrawn'],
        'visa_approved' => ['enrolled'],
        'enrolled' => ['closed'],
        // Terminals have no further transitions (closed, rejected, withdrawn, visa_refused)
    ];

    // Consultants: no CLOSED, no reversal, subset of forward transitions only
    private const CONSULTANT_TRANSITIONS = [
        'draft' => ['profile_check'],
        'profile_check' => ['document_pending', 'ready_to_apply'],
        'document_pending' => ['ready_to_apply'],
        'ready_to_apply' => ['submitted'],
        'submitted' => ['acknowledged'],
        'acknowledged' => ['under_review'],
        'under_review' => ['interview_required', 'conditional_offer', 'unconditional_offer'],
        'interview_required' => ['conditional_offer', 'unconditional_offer'],
        'conditional_offer' => ['unconditional_offer', 'deposit_required'],
        'unconditional_offer' => ['deposit_required'],
        'deposit_required' => ['deposit_paid'],
        'deposit_paid' => ['cas_requested'],
        'cas_requested' => ['cas_issued'],
        'cas_issued' => ['visa_preparation'],
        'visa_preparation' => ['visa_applied'],
        'visa_applied' => ['visa_approved', 'visa_refused'],
        'visa_approved' => ['enrolled'],
    ];

    // Statuses that require a written reason
    private const REQUIRES_REASON = ['rejected', 'withdrawn', 'visa_refused'];

    public function getAllowed(Application $application, User $actor): array
    {
        $map = $actor->isAdmin() ? self::ADMIN_TRANSITIONS : self::CONSULTANT_TRANSITIONS;

        return $map[$application->status] ?? [];
    }

    public function canTransition(Application $application, string $toStatus, User $actor): bool
    {
        return in_array($toStatus, $this->getAllowed($application, $actor));
    }

    public function requiresReason(string $toStatus): bool
    {
        return in_array($toStatus, self::REQUIRES_REASON);
    }

    /**
     * @throws InvalidArgumentException when the transition is not allowed
     */
    public function transition(Application $application, string $toStatus, User $actor, ?string $reason = null): void
    {
        if (! $this->canTransition($application, $toStatus, $actor)) {
            throw new InvalidArgumentException(
                "Cannot transition from [{$application->status}] to [{$toStatus}]."
            );
        }

        if ($this->requiresReason($toStatus) && blank($reason)) {
            throw new InvalidArgumentException("A reason is required to move to [{$toStatus}].");
        }

        $from = $application->status;

        $application->update([
            'status' => $toStatus,
            'submitted_at' => $toStatus === 'submitted' ? now() : $application->submitted_at,
            'decision_at' => in_array($toStatus, ['rejected', 'unconditional_offer', 'enrolled']) ? now() : $application->decision_at,
        ]);

        $application->statusHistory()->create([
            'changed_by' => $actor->id,
            'from_status' => $from,
            'to_status' => $toStatus,
            'reason' => $reason,
        ]);
    }
}

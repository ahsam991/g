<?php

namespace App\Services;

use App\Models\Application;
use App\Models\Commission;
use App\Models\User;
use InvalidArgumentException;

/**
 * Consultant commission = university commission x consultant rate x split share.
 * The rate and split are copied onto the row, so a later change to the consultant's rate only affects future commissions.
 */
class CommissionCalculator
{
    private const ELIGIBLE_STATUSES = ['enrolled', 'closed'];

    public function amount(float $universityCommission, float $ratePercent, float $splitPercent = 100): float
    {
        return round($universityCommission * $ratePercent / 100 * $splitPercent / 100, 2);
    }

    public function recordForEnrolment(Application $application, float $universityCommission, string $currency = 'GBP'): Commission
    {
        if (! in_array($application->status, self::ELIGIBLE_STATUSES, true)) {
            throw new InvalidArgumentException('Commission can only be recorded once the student is enrolled.');
        }

        $consultantId = $application->assigned_to ?? $application->candidate?->assigned_to;
        $consultant = $consultantId ? User::find($consultantId) : null;
        if ($consultant === null) {
            throw new InvalidArgumentException('Assign a consultant to this application before recording commission.');
        }

        if ($application->commissions()->where('consultant_id', $consultant->id)->exists()) {
            throw new InvalidArgumentException('Commission for this consultant is already recorded on this application.');
        }

        $rate = (float) $consultant->commission_rate;

        return $application->commissions()->create([
            'consultant_id' => $consultant->id,
            'university_commission' => $universityCommission,
            'rate_percent' => $rate,
            'split_percent' => 100,
            'amount' => $this->amount($universityCommission, $rate),
            'currency' => $currency,
            'status' => 'pending',
        ]);
    }
}

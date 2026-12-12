<?php

namespace App\Services;

use App\Models\Application;
use App\Models\Commission;
use App\Models\User;
use App\Support\Money;
use Illuminate\Database\UniqueConstraintViolationException;
use InvalidArgumentException;

/**
 * Consultant commission = university commission x consultant rate x split share.
 * The rate and split are copied onto the row, so a later change to the consultant's rate only affects future commissions.
 */
class CommissionCalculator
{
    private const ELIGIBLE_STATUSES = ['enrolled', 'closed'];

    /** Amounts are integer pence internally, so the split is exact and never drifts. */
    public function amount(float|string $universityCommission, string $ratePercent, string $splitPercent = '100'): float
    {
        $minor = Money::toMinor($universityCommission);
        $minor = Money::percentOf($minor, $ratePercent);
        $minor = Money::percentOf($minor, $splitPercent);

        return (float) Money::fromMinor($minor);
    }

    public function recordForEnrolment(Application $application, float|string $universityCommission, string $currency = 'GBP'): Commission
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

        $rate = number_format((float) $consultant->commission_rate, 2, '.', '');

        try {
            // The unique (application, consultant) index decides a race between two requests. The loser gets a clear message.
            return $application->commissions()->create([
                'consultant_id' => $consultant->id,
                'university_commission' => Money::fromMinor(Money::toMinor($universityCommission)),
                'rate_percent' => $rate,
                'split_percent' => '100.00',
                'amount' => number_format($this->amount($universityCommission, $rate), 2, '.', ''),
                'currency' => $currency,
                'status' => 'pending',
            ]);
        } catch (UniqueConstraintViolationException) {
            throw new InvalidArgumentException('Commission for this consultant is already recorded on this application.');
        }
    }
}

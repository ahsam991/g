<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\Candidate;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

/**
 * Turns a consultant's weekly availability into bookable slots and books appointments without double-booking.
 * Availability is entered in UK time; appointments are stored in UTC.
 */
class AppointmentScheduler
{
    public const SLOT_MINUTES = 30;

    /** @return array<string, array<int, CarbonImmutable>> Open slot start times (UTC), keyed by local date (Y-m-d). */
    public function openSlots(User $consultant, int $days = 14): array
    {
        $zone = config('app.display_timezone');
        $now = CarbonImmutable::now('UTC');
        $until = $now->addDays($days);

        $booked = Appointment::where('consultant_id', $consultant->id)
            ->where('status', 'booked')
            ->whereBetween('starts_at', [$now->subDay(), $until->addDay()])
            ->get(['starts_at', 'ends_at']);

        $slots = [];
        $day = $now->setTimezone($zone)->startOfDay();
        $lastDay = $until->setTimezone($zone)->startOfDay();

        for (; $day->lte($lastDay); $day = $day->addDay()) {
            foreach ($consultant->availabilitySlots->where('weekday', $day->dayOfWeekIso) as $window) {
                $start = CarbonImmutable::parse($day->format('Y-m-d').' '.$window->starts_at, $zone);
                $end = CarbonImmutable::parse($day->format('Y-m-d').' '.$window->ends_at, $zone);

                for ($slot = $start; $slot->addMinutes(self::SLOT_MINUTES)->lte($end); $slot = $slot->addMinutes(self::SLOT_MINUTES)) {
                    $slotUtc = $slot->setTimezone('UTC');
                    $slotEnd = $slotUtc->addMinutes(self::SLOT_MINUTES);
                    if ($slotUtc->lte($now)) {
                        continue;
                    }
                    $clash = $booked->contains(fn ($a) => $a->starts_at->lt($slotEnd) && $a->ends_at->gt($slotUtc));
                    if (! $clash) {
                        $slots[$day->format('Y-m-d')][] = $slotUtc;
                    }
                }
            }
        }

        return $slots;
    }

    /**
     * @param  bool  $mustBeOpen  true when a student books: the time must be one of the consultant's open slots.
     *
     * @throws InvalidArgumentException when the time is taken, in the past, or (for students) not an open slot
     */
    public function book(
        Candidate $candidate,
        User $consultant,
        CarbonImmutable $startsAtUtc,
        int $minutes,
        string $mode,
        ?string $notes,
        User $actor,
        bool $mustBeOpen,
    ): Appointment {
        if ($startsAtUtc->lte(now())) {
            throw new InvalidArgumentException('Choose a time in the future.');
        }

        if ($mustBeOpen) {
            $open = collect($this->openSlots($consultant))->flatten()->contains(fn ($slot) => $slot->equalTo($startsAtUtc));
            if (! $open) {
                throw new InvalidArgumentException('That time is no longer available. Please pick another slot.');
            }
        }

        $endsAtUtc = $startsAtUtc->addMinutes($minutes);

        return DB::transaction(function () use ($candidate, $consultant, $startsAtUtc, $endsAtUtc, $mode, $notes, $actor) {
            // Lock the consultant's row so two bookings for the same time cannot both pass the clash check.
            User::whereKey($consultant->id)->lockForUpdate()->first();

            $clash = Appointment::where('consultant_id', $consultant->id)
                ->where('status', 'booked')
                ->where('starts_at', '<', $endsAtUtc)
                ->where('ends_at', '>', $startsAtUtc)
                ->exists();

            if ($clash) {
                throw new InvalidArgumentException('The consultant already has an appointment at that time.');
            }

            return Appointment::create([
                'candidate_id' => $candidate->id,
                'consultant_id' => $consultant->id,
                'starts_at' => $startsAtUtc,
                'ends_at' => $endsAtUtc,
                'status' => 'booked',
                'mode' => $mode,
                'notes' => $notes,
                'created_by' => $actor->id,
            ]);
        });
    }
}

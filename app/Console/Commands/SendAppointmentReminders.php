<?php

namespace App\Console\Commands;

use App\Models\Appointment;
use App\Notifications\AppointmentNotification;
use Illuminate\Console\Command;

/** Runs hourly. Each appointment gets one reminder, sent within 24 hours of its start. */
class SendAppointmentReminders extends Command
{
    protected $signature = 'appointments:send-reminders';

    protected $description = 'Remind students and consultants about appointments in the next 24 hours';

    public function handle(): int
    {
        $due = Appointment::with(['candidate.portalAccount', 'consultant'])
            ->where('status', 'booked')
            ->whereNull('reminded_at')
            ->whereBetween('starts_at', [now(), now()->addDay()])
            ->get();

        foreach ($due as $appointment) {
            $appointment->candidate->portalAccount?->notify(new AppointmentNotification($appointment, AppointmentNotification::REMINDER, route('portal.appointments')));
            $appointment->consultant->notify(new AppointmentNotification($appointment, AppointmentNotification::REMINDER, route('appointments.index')));
            $appointment->update(['reminded_at' => now()]);
        }

        $this->info("Sent {$due->count()} reminder(s).");

        return self::SUCCESS;
    }
}

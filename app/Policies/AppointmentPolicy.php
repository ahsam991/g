<?php

namespace App\Policies;

use App\Models\Appointment;
use App\Models\User;

/** Admins pass through Gate::before. */
class AppointmentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('appointments.manage');
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('appointments.manage');
    }

    /** Completing an appointment is staff-only: a student can book or cancel, never complete. */
    public function complete(User $user, Appointment $appointment): bool
    {
        return ! $user->isStudent()
            && $user->hasPermission('appointments.manage')
            && ($appointment->consultant_id === $user->id || $appointment->candidate?->assigned_to === $user->id);
    }

    /** Cancel: the consultant on the appointment, the student's consultant, or the student themselves. */
    public function update(User $user, Appointment $appointment): bool
    {
        if ($user->isStudent()) {
            return $user->candidate_id === $appointment->candidate_id;
        }

        return $user->hasPermission('appointments.manage')
            && ($appointment->consultant_id === $user->id || $appointment->candidate?->assigned_to === $user->id);
    }
}

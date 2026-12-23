<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Notifications\AppointmentNotification;
use App\Services\AppointmentScheduler;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use InvalidArgumentException;

/** Students book an open slot with their own consultant, and can cancel their own future bookings. */
class PortalAppointmentController extends Controller
{
    public function index(Request $request, AppointmentScheduler $scheduler): View
    {
        $candidate = $request->user()->candidate;
        abort_if($candidate === null, 404);
        $consultant = $candidate->consultant?->load('availabilitySlots');

        return view('portal.appointments', [
            'consultant' => $consultant,
            'slots' => $consultant ? $scheduler->openSlots($consultant) : [],
            'upcoming' => $candidate->appointments()->upcoming()->with('consultant:id,name')->get(),
        ]);
    }

    public function store(Request $request, AppointmentScheduler $scheduler): RedirectResponse
    {
        $candidate = $request->user()->candidate;
        abort_if($candidate === null || $candidate->consultant === null, 404);
        $this->authorize('bookAppointment', $candidate);

        $data = $request->validate([
            'slot' => ['required', 'date'],
            'mode' => ['required', 'in:'.implode(',', array_keys(Appointment::MODES))],
        ]);
        $consultant = $candidate->consultant->load('availabilitySlots');

        try {
            $appointment = $scheduler->book($candidate, $consultant, CarbonImmutable::parse($data['slot'])->setTimezone('UTC'),
                AppointmentScheduler::SLOT_MINUTES, $data['mode'], null, $request->user(), mustBeOpen: true);
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['slot' => $e->getMessage()]);
        }

        AppointmentController::notify($appointment, AppointmentNotification::BOOKED, $request->user());

        return redirect()->route('portal.appointments')->with('status', 'Appointment booked. A calendar invite is on its way to your email.');
    }

    public function cancel(Request $request, Appointment $appointment): RedirectResponse
    {
        $this->authorize('update', $appointment);
        abort_unless($appointment->status === 'booked' && $appointment->starts_at->isFuture(), 422);

        $appointment->update(['status' => 'cancelled']);
        AppointmentController::notify($appointment, AppointmentNotification::CANCELLED, $request->user());

        return back()->with('status', 'Appointment cancelled.');
    }
}

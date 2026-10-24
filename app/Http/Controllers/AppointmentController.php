<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAppointmentRequest;
use App\Models\Appointment;
use App\Models\Candidate;
use App\Models\Role;
use App\Models\User;
use App\Notifications\AppointmentNotification;
use App\Services\AppointmentScheduler;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use InvalidArgumentException;

class AppointmentController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Appointment::class);
        $user = $request->user();
        $past = $request->boolean('past');

        $appointments = Appointment::with(['candidate:id,uid,first_name,last_name,assigned_to', 'consultant:id,name'])
            ->when(! $user->isAdmin(), fn ($q) => $q->where(fn ($w) => $w->where('consultant_id', $user->id)
                ->orWhereHas('candidate', fn ($c) => $c->where('assigned_to', $user->id))))
            ->when($past,
                fn ($q) => $q->where(fn ($w) => $w->where('starts_at', '<', now())->orWhere('status', '!=', 'booked'))->orderByDesc('starts_at'),
                fn ($q) => $q->where('status', 'booked')->where('starts_at', '>=', now())->orderBy('starts_at'))
            ->paginate(20)
            ->withQueryString();

        return view('appointments.index', compact('appointments', 'past'));
    }

    public function create(Request $request): View
    {
        $this->authorize('create', Appointment::class);
        $user = $request->user();

        return view('appointments.create', [
            'students' => Candidate::visibleTo($user)->orderBy('first_name')->limit(500)->get(['id', 'uid', 'first_name', 'last_name']),
            'consultants' => $user->isAdmin()
                ? User::whereHas('role', fn ($q) => $q->whereIn('slug', [Role::CONSULTANT, Role::ADMIN]))->orderBy('name')->get(['id', 'name'])
                : collect([$user]),
            'selectedStudent' => $request->integer('candidate') ?: null,
        ]);
    }

    public function store(StoreAppointmentRequest $request, AppointmentScheduler $scheduler): RedirectResponse
    {
        $user = $request->user();
        $candidate = Candidate::findOrFail($request->integer('candidate_id'));
        $this->authorize('bookAppointment', $candidate);

        $consultant = User::findOrFail($request->integer('consultant_id'));
        abort_unless($user->isAdmin() || $consultant->id === $user->id, 403);

        $start = CarbonImmutable::parse($request->input('date').' '.$request->input('time'), config('app.display_timezone'))->setTimezone('UTC');

        try {
            $appointment = $scheduler->book($candidate, $consultant, $start, $request->integer('duration'), $request->input('mode'), $request->input('notes'), $user, mustBeOpen: false);
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['time' => $e->getMessage()])->withInput();
        }

        $this->notify($appointment, AppointmentNotification::BOOKED, $user);

        return redirect()->route('appointments.index')->with('status', 'Appointment booked.');
    }

    public function cancel(Request $request, Appointment $appointment): RedirectResponse
    {
        $this->authorize('update', $appointment);
        abort_unless($appointment->status === 'booked', 422, 'Only booked appointments can be cancelled.');

        $appointment->update(['status' => 'cancelled']);
        $this->notify($appointment, AppointmentNotification::CANCELLED, $request->user());

        return back()->with('status', 'Appointment cancelled.');
    }

    public function complete(Request $request, Appointment $appointment): RedirectResponse
    {
        $this->authorize('update', $appointment);
        abort_if($request->user()->isStudent(), 403);
        abort_unless($appointment->status === 'booked', 422, 'Only booked appointments can be completed.');

        $appointment->update(['status' => 'completed']);

        return back()->with('status', 'Appointment marked as completed.');
    }

    /** Tells the student (if they have portal access) and the consultant, except whoever made the change. */
    public static function notify(Appointment $appointment, string $event, User $actor): void
    {
        $appointment->loadMissing(['candidate.portalAccount', 'consultant']);

        $student = $appointment->candidate->portalAccount;
        if ($student && $student->id !== $actor->id) {
            $student->notify(new AppointmentNotification($appointment, $event, route('portal.appointments')));
        }
        if ($appointment->consultant->id !== $actor->id) {
            $appointment->consultant->notify(new AppointmentNotification($appointment, $event, route('appointments.index')));
        }
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Requests\AvailabilitySlotRequest;
use App\Models\AvailabilitySlot;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Each consultant manages their own weekly hours. */
class AvailabilityController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->hasPermission('appointments.manage'), 403);

        return view('appointments.availability', ['slots' => $request->user()->availabilitySlots]);
    }

    public function store(AvailabilitySlotRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $overlaps = $request->user()->availabilitySlots()
            ->where('weekday', $data['weekday'])
            ->where('starts_at', '<', $data['ends_at'])
            ->where('ends_at', '>', $data['starts_at'])
            ->exists();

        if ($overlaps) {
            return back()->withErrors(['starts_at' => 'This overlaps hours you already set for that day.'])->withInput();
        }

        $request->user()->availabilitySlots()->create($data);

        return back()->with('status', 'Hours added.');
    }

    public function destroy(Request $request, AvailabilitySlot $slot): RedirectResponse
    {
        abort_unless($slot->user_id === $request->user()->id, 404);

        $slot->delete();

        return back()->with('status', 'Hours removed.');
    }
}

<x-layouts.portal title="Appointments">
    <h1 class="text-3xl">Appointments</h1>
    <p class="mt-1 text-sm text-slate-600">All times are UK time.</p>

    <section class="mt-6" aria-labelledby="upcoming-heading">
        <h2 id="upcoming-heading" class="text-xl">Booked</h2>
        <ul class="mt-3 space-y-3">
            @forelse($upcoming as $appointment)
                <li class="apple-card flex flex-wrap items-center justify-between gap-3 p-4">
                    <span class="text-sm">
                        <span class="block font-semibold text-slate-900">{{ $appointment->starts_at->copy()->setTimezone(config('app.display_timezone'))->format('l j F Y, H:i') }}</span>
                        <span class="text-slate-600">With {{ $appointment->consultant->name }} · {{ App\Models\Appointment::MODES[$appointment->mode] ?? $appointment->mode }}</span>
                    </span>
                    <form method="POST" action="{{ route('portal.appointments.cancel', $appointment) }}" x-data x-on:submit.prevent="confirm('Cancel this appointment?') && $el.submit()">@csrf
                        <button type="submit" class="min-h-[44px] px-3 text-sm font-semibold text-red-700 hover:underline">Cancel</button>
                    </form>
                </li>
            @empty
                <li class="text-sm text-slate-600">Nothing booked yet.</li>
            @endforelse
        </ul>
    </section>

    <section class="mt-10" aria-labelledby="book-heading">
        <h2 id="book-heading" class="text-xl">Book a time</h2>
        @if(! $consultant)
            <p class="mt-2 text-sm text-slate-600">You can book once a consultant has been assigned to you.</p>
        @elseif(empty($slots))
            <p class="mt-2 text-sm text-slate-600">{{ $consultant->name }} has no open times in the next two weeks. Send a message to arrange a time.</p>
        @else
            <form method="POST" action="{{ route('portal.appointments.store') }}" class="mt-3">
                @csrf
                <x-input-error :messages="$errors->get('slot')" class="mb-3" />
                <fieldset class="space-y-5">
                    <legend class="text-sm text-slate-700">Pick a 30-minute slot with {{ $consultant->name }}.</legend>
                    @foreach($slots as $date => $times)
                        <div>
                            <p class="mb-2 text-sm font-semibold text-slate-900">{{ \Carbon\Carbon::parse($date)->format('l j F') }}</p>
                            <div class="flex flex-wrap gap-2">
                                @foreach($times as $time)
                                    <label class="cursor-pointer">
                                        <input type="radio" name="slot" value="{{ $time->toIso8601String() }}" class="peer sr-only" required>
                                        <span class="inline-flex min-h-[44px] items-center rounded-xl border border-slate-300 bg-white px-4 text-sm font-semibold text-slate-800 peer-checked:border-teal peer-checked:bg-teal peer-checked:text-white peer-focus-visible:ring-2 peer-focus-visible:ring-teal">{{ $time->copy()->setTimezone(config('app.display_timezone'))->format('H:i') }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </fieldset>
                <div class="mt-6 flex flex-wrap items-end gap-3">
                    <label class="text-sm font-semibold text-slate-800">How
                        <select name="mode" class="mt-1 block rounded-xl border border-slate-300 px-3 py-2 text-base">
                            @foreach(App\Models\Appointment::MODES as $value => $label)
                                <option value="{{ $value }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </label>
                    <button type="submit" class="min-h-[44px] rounded-xl bg-[#8B6508] px-5 text-sm font-semibold text-white hover:bg-[#B8860B]">Book this time</button>
                </div>
            </form>
        @endif
    </section>
</x-layouts.portal>

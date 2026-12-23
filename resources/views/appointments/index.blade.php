<x-layouts.crm title="Appointments">
    <x-page-header title="Appointments" subtitle="Times are shown in UK time.">
        <x-slot:actions>
            <a href="{{ route('availability.index') }}" class="inline-flex min-h-[44px] items-center rounded-xl border border-slate-200 bg-white px-4 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50">My weekly hours</a>
            <x-primary-button :href="route('appointments.create')"><span>Book appointment</span></x-primary-button>
        </x-slot:actions>
    </x-page-header>

    <nav class="mb-4 flex gap-2 text-xs font-semibold" aria-label="Appointment lists">
        <a href="{{ route('appointments.index') }}" class="inline-flex min-h-[44px] items-center rounded-xl px-4 {{ $past ? 'text-slate-600 hover:bg-white' : 'bg-white text-slate-900 shadow-sm ring-1 ring-slate-200' }}" @if(! $past) aria-current="page" @endif>Upcoming</a>
        <a href="{{ route('appointments.index', ['past' => 1]) }}" class="inline-flex min-h-[44px] items-center rounded-xl px-4 {{ $past ? 'bg-white text-slate-900 shadow-sm ring-1 ring-slate-200' : 'text-slate-600 hover:bg-white' }}" @if($past) aria-current="page" @endif>Past and cancelled</a>
    </nav>

    @if($appointments->isEmpty())
        <x-empty-state :title="$past ? 'No past appointments' : 'No upcoming appointments'" description="Book an appointment with a student, or set your weekly hours so students can book themselves." />
    @else
        <div class="apple-card overflow-hidden">
            <ul class="divide-y divide-slate-100">
                @foreach($appointments as $appointment)
                    @php($local = $appointment->starts_at->copy()->setTimezone(config('app.display_timezone')))
                    <li class="flex flex-col gap-3 p-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-slate-900">{{ $local->format('D j M Y, H:i') }} · {{ $appointment->starts_at->diffInMinutes($appointment->ends_at) }} min</p>
                            <p class="break-words text-xs text-slate-600">
                                <a href="{{ route('candidates.show', $appointment->candidate) }}" class="font-semibold text-blue hover:underline">{{ $appointment->candidate->first_name }} {{ $appointment->candidate->last_name }}</a>
                                · {{ $appointment->consultant->name }} · {{ App\Models\Appointment::MODES[$appointment->mode] ?? $appointment->mode }}
                            </p>
                            @if($appointment->notes)<p class="mt-1 break-words text-xs text-slate-600">{{ $appointment->notes }}</p>@endif
                        </div>
                        <div class="flex items-center gap-2">
                            <x-status-badge :status="$appointment->status" />
                            @if($appointment->status === 'booked')
                                @can('update', $appointment)
                                    <form method="POST" action="{{ route('appointments.complete', $appointment) }}">@csrf
                                        <button type="submit" class="min-h-[44px] rounded-xl border border-slate-200 bg-white px-3 text-xs font-semibold text-slate-700 hover:bg-slate-50">Mark done</button>
                                    </form>
                                    <form method="POST" action="{{ route('appointments.cancel', $appointment) }}" x-data x-on:submit.prevent="confirm('Cancel this appointment? The student will be told.') && $el.submit()">@csrf
                                        <button type="submit" class="min-h-[44px] px-2 text-xs font-semibold text-red-700 hover:underline">Cancel</button>
                                    </form>
                                @endcan
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
        <div class="mt-4">{{ $appointments->links() }}</div>
    @endif
</x-layouts.crm>

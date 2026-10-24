<x-layouts.crm title="My weekly hours">
    <x-page-header title="My weekly hours" subtitle="Students can book 30-minute slots inside these hours, up to two weeks ahead. Times are UK time." />

    <div class="mx-auto grid max-w-2xl gap-6">
        <section class="apple-card p-6" aria-labelledby="hours-heading">
            <h2 id="hours-heading" class="text-base font-semibold text-slate-900">Current hours</h2>
            <ul class="mt-3 divide-y divide-slate-100">
                @forelse($slots as $slot)
                    <li class="flex items-center justify-between gap-3 py-2.5 text-sm">
                        <span class="text-slate-800">{{ App\Models\AvailabilitySlot::WEEKDAYS[$slot->weekday] }}, {{ substr($slot->starts_at, 0, 5) }} to {{ substr($slot->ends_at, 0, 5) }}</span>
                        <form method="POST" action="{{ route('availability.destroy', $slot) }}">@csrf @method('DELETE')
                            <button type="submit" class="min-h-[44px] px-2 text-xs font-semibold text-red-700 hover:underline">Remove</button>
                        </form>
                    </li>
                @empty
                    <li class="py-2.5 text-sm text-slate-600">No hours set yet, so students cannot book you.</li>
                @endforelse
            </ul>
        </section>

        <form method="POST" action="{{ route('availability.store') }}" class="apple-card grid gap-4 p-6 sm:grid-cols-3">
            @csrf
            <div>
                <x-input-label for="weekday" value="Day" class="text-xs font-semibold text-slate-700" />
                <select id="weekday" name="weekday" class="mt-1.5 block w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm">
                    @foreach(App\Models\AvailabilitySlot::WEEKDAYS as $number => $day)
                        <option value="{{ $number }}" @selected(old('weekday') == $number)>{{ $day }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <x-input-label for="starts_at" value="From" class="text-xs font-semibold text-slate-700" />
                <x-text-input id="starts_at" name="starts_at" type="time" step="1800" class="mt-1.5 block w-full text-sm" :value="old('starts_at', '09:00')" required />
            </div>
            <div>
                <x-input-label for="ends_at" value="To" class="text-xs font-semibold text-slate-700" />
                <x-text-input id="ends_at" name="ends_at" type="time" step="1800" class="mt-1.5 block w-full text-sm" :value="old('ends_at', '17:00')" required />
            </div>
            <div class="sm:col-span-3">
                <x-input-error :messages="array_merge($errors->get('starts_at'), $errors->get('ends_at'))" class="mb-2" />
                <x-primary-button>Add hours</x-primary-button>
            </div>
        </form>
    </div>
</x-layouts.crm>

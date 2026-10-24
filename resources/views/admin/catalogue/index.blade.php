<x-layouts.crm title="Course Catalogue">
    <x-page-header title="Course Catalogue" subtitle="Courses across partner universities, filtered by country, level and intake.">
        @can('catalogue.manage')
        <x-slot:actions>
            <x-primary-button :href="route('admin.courses.create')">
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                <span>Add Course</span>
            </x-primary-button>
        </x-slot:actions>
        @endcan
    </x-page-header>

    <form method="GET" class="mb-6 grid grid-cols-1 gap-3 rounded-xl border border-line bg-white p-4 shadow-sm sm:grid-cols-5">
        <div>
            <label for="country" class="block text-xs font-medium text-ink">Country</label>
            <select id="country" name="country" class="mt-1 block w-full rounded-lg border border-line bg-canvas px-3 py-2 text-sm focus:border-[#8B6508] focus:ring-navy">
                <option value="">All countries</option>
                @foreach($countries as $country)
                    <option value="{{ $country->id }}" @selected(request('country') == $country->id)>{{ $country->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="level" class="block text-xs font-medium text-ink">Study level</label>
            <select id="level" name="level" class="mt-1 block w-full rounded-lg border border-line bg-canvas px-3 py-2 text-sm focus:border-[#8B6508] focus:ring-navy">
                <option value="">All levels</option>
                @foreach($levels as $level)
                    <option value="{{ $level->id }}" @selected(request('level') == $level->id)>{{ $level->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="intake" class="block text-xs font-medium text-ink">Intake</label>
            <select id="intake" name="intake" class="mt-1 block w-full rounded-lg border border-line bg-canvas px-3 py-2 text-sm focus:border-[#8B6508] focus:ring-navy">
                <option value="">All intakes</option>
                @foreach($intakes as $intake)
                    <option value="{{ $intake->id }}" @selected(request('intake') == $intake->id)>{{ $intake->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="candidate" class="block text-xs font-medium text-ink">Check for student</label>
            <select id="candidate" name="candidate" class="mt-1 block w-full rounded-lg border border-line bg-canvas px-3 py-2 text-sm focus:border-navy focus:ring-navy">
                <option value="">No student</option>
                @foreach($students as $student)
                    <option value="{{ $student->id }}" @selected(request('candidate') == $student->id)>{{ $student->uid }} · {{ $student->first_name }} {{ $student->last_name }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex items-end gap-3">
            <button type="submit" class="min-h-[44px] rounded-lg bg-navy px-4 py-2 text-sm font-semibold text-white shadow-sm">Filter</button>
            @if(request()->anyFilled(['country', 'level', 'intake', 'candidate']))
                <a href="{{ route('admin.catalogue.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-800">Clear</a>
            @endif
        </div>
    </form>

    @if($courses->isEmpty())
        <x-empty-state title="No courses match these filters" description="Try another country, level or intake, or add a course." />
    @else
        <div class="overflow-hidden rounded-xl border border-line bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-line text-left text-sm">
                    <thead class="bg-canvas text-xs font-semibold uppercase tracking-wider text-muted">
                        <tr>
                            <th class="px-4 py-3">Course</th>
                            <th class="px-4 py-3">University</th>
                            <th class="px-4 py-3">Country</th>
                            <th class="px-4 py-3">Level</th>
                            <th class="px-4 py-3">Intakes</th>
                            <th class="px-4 py-3">Tuition (GBP)</th>
                            @if($candidate)<th class="px-4 py-3">Eligibility</th>@endif
                            <th class="px-4 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach($courses as $course)
                            <tr>
                                <td class="px-4 py-3 font-semibold text-ink">{{ $course->name }}</td>
                                <td class="px-4 py-3 text-ink">{{ $course->university->name }}</td>
                                <td class="px-4 py-3 text-muted">{{ $course->university->destination->name }}</td>
                                <td class="px-4 py-3 text-muted">{{ $course->studyLevel?->name ?? $course->level ?? '—' }}</td>
                                <td class="px-4 py-3 text-muted">{{ $course->intakes->pluck('name')->join(', ') ?: '—' }}</td>
                                <td class="px-4 py-3 text-muted">{{ $course->tuition_fee_gbp ? '£' . number_format($course->tuition_fee_gbp, 0) : '—' }}</td>
                                @if($candidate)
                                    @php($result = $eligibility[$course->id])
                                    <td class="px-4 py-3">
                                        <span @class([
                                            'rounded-full px-2.5 py-0.5 text-xs font-semibold',
                                            'bg-emerald-50 text-emerald-800' => $result['eligible'] === true,
                                            'bg-red-50 text-red-800' => $result['eligible'] === false,
                                            'bg-amber-50 text-amber-800' => $result['eligible'] === null,
                                        ])>{{ $result['eligible'] === true ? 'Eligible' : ($result['eligible'] === false ? 'Not eligible' : 'Check details') }}</span>
                                        @foreach($result['reasons'] as $reason)<p class="mt-1 text-xs text-muted">{{ $reason }}</p>@endforeach
                                    </td>
                                @endif
                                <td class="px-4 py-3 text-right">
                                    @can('update', $course)
                                        <a href="{{ route('admin.courses.edit', $course) }}" class="font-semibold text-navy hover:underline">Edit</a>
                                    @endcan
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-4">{{ $courses->links() }}</div>
    @endif
</x-layouts.crm>

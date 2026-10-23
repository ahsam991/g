<x-layouts.crm title="Application Deadlines">
    <x-page-header title="Application Deadlines" :subtitle="'Course intake deadlines from ' . $from->format('j M Y') . ' to ' . $to->format('j M Y') . '.'" />

    @if($courses->isEmpty())
        <x-empty-state title="No deadlines in the next 60 days" description="Deadlines appear here once an intake has an application deadline set on its course." />
    @else
        <div class="overflow-hidden rounded-xl border border-line bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-line text-left text-sm">
                    <thead class="bg-canvas text-xs font-semibold uppercase tracking-wider text-muted">
                        <tr>
                            <th class="px-4 py-3">Deadline</th>
                            <th class="px-4 py-3">Course</th>
                            <th class="px-4 py-3">University</th>
                            <th class="px-4 py-3">Level</th>
                            <th class="px-4 py-3">Intake</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach($courses as $row)
                            <tr>
                                <td class="px-4 py-3 font-semibold text-ink">{{ \Carbon\Carbon::parse($row->deadline)->format('j M Y') }}</td>
                                <td class="px-4 py-3 text-ink">{{ $row->course->name }}</td>
                                <td class="px-4 py-3 text-muted">{{ $row->course->university->name }}</td>
                                <td class="px-4 py-3 text-muted">{{ $row->course->studyLevel?->name ?? '—' }}</td>
                                <td class="px-4 py-3 text-muted">{{ $row->intake }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</x-layouts.crm>

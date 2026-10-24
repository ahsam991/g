<x-layouts.crm title="Reports">
    <x-page-header title="Reports" :subtitle="$ownOnly ? 'Figures for your own students, leads and applications.' : 'Live figures across the whole agency.'" />

    <div class="grid gap-6 lg:grid-cols-2">
        @foreach($reports as $key => $report)
            @php($max = collect($report['rows'])->max(fn ($row) => is_numeric($row[1] ?? null) ? $row[1] : 0) ?: 1)
            <section class="apple-card p-6" aria-labelledby="report-{{ $key }}">
                <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                    <h2 id="report-{{ $key }}" class="text-base font-semibold text-slate-900">{{ $report['title'] }}</h2>
                    @if(auth()->user()->isAdmin() || auth()->user()->can('reports.export'))
                        <div class="flex gap-2 text-xs font-semibold">
                            <a href="{{ route('reports.export', [$key, 'csv']) }}" class="inline-flex min-h-[44px] items-center rounded-lg border border-slate-200 px-3 text-slate-700 hover:bg-slate-50">CSV</a>
                            <a href="{{ route('reports.export', [$key, 'xlsx']) }}" class="inline-flex min-h-[44px] items-center rounded-lg border border-slate-200 px-3 text-slate-700 hover:bg-slate-50">Excel</a>
                        </div>
                    @endif
                </div>
                @if(empty($report['rows']))
                    <p class="text-sm text-slate-600">No data yet.</p>
                @else
                    <table class="w-full text-sm">
                        <thead class="sr-only"><tr>@foreach($report['headings'] as $heading)<th scope="col">{{ $heading }}</th>@endforeach</tr></thead>
                        <tbody>
                            @foreach($report['rows'] as $row)
                                <tr class="border-b border-slate-100 last:border-0">
                                    <th scope="row" class="w-2/5 py-2 pr-3 text-left font-medium text-slate-800">{{ $row[0] }}</th>
                                    <td class="py-2">
                                        <div class="flex items-center gap-2">
                                            <div class="h-2.5 rounded-full bg-[#B8860B]" style="width: {{ max(2, round((is_numeric($row[1]) ? $row[1] : 0) / $max * 100)) }}%" aria-hidden="true"></div>
                                            <span class="whitespace-nowrap font-semibold text-slate-900">{{ is_float($row[1]) ? number_format($row[1], 2) : $row[1] }}</span>
                                            @foreach(array_slice($row, 2) as $i => $extra)
                                                <span class="whitespace-nowrap text-xs text-slate-600">{{ $report['headings'][$i + 2] }}: {{ $extra }}</span>
                                            @endforeach
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </section>
        @endforeach
    </div>
</x-layouts.crm>

<x-layouts.crm title="Commissions">
    <x-page-header title="Commissions" :subtitle="$seesAll ? 'Consultant commission on enrolled students. Approve to include in the next payroll run.' : 'Your commission lines.'" />

    <nav class="mb-4 flex flex-wrap gap-2 text-xs font-semibold" aria-label="Filter by status">
        @foreach(['' => 'All', 'pending' => 'Pending', 'approved' => 'Approved', 'paid' => 'Paid'] as $value => $label)
            <a href="{{ route('finance.commissions.index', $value ? ['status' => $value] : []) }}" class="inline-flex min-h-[44px] items-center rounded-xl px-4 {{ request('status', '') === $value ? 'bg-white text-slate-900 shadow-sm ring-1 ring-slate-200' : 'text-slate-600 hover:bg-white' }}">{{ $label }}</a>
        @endforeach
    </nav>

    @if($commissions->isEmpty())
        <x-empty-state title="No commission lines" description="Commission is recorded on an application once the student is enrolled." />
    @else
        <div class="apple-card overflow-hidden">
            <ul class="divide-y divide-slate-100">
                @foreach($commissions as $commission)
                    <li class="flex flex-col gap-2 p-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="min-w-0 text-sm">
                            <p class="font-semibold text-slate-900">{{ $commission->currency }} {{ number_format($commission->amount, 2) }}
                                <span class="font-normal text-slate-600">= {{ number_format($commission->university_commission, 2) }} × {{ rtrim(rtrim(number_format($commission->rate_percent, 2), '0'), '.') }}% × {{ rtrim(rtrim(number_format($commission->split_percent, 2), '0'), '.') }}%</span></p>
                            <p class="break-words text-xs text-slate-600">
                                <a href="{{ route('applications.show', $commission->application_id) }}" class="font-semibold text-blue hover:underline">{{ $commission->application->uid }}</a>
                                · {{ $commission->application->candidate?->first_name }} {{ $commission->application->candidate?->last_name }}
                                @if($seesAll) · {{ $commission->consultant->name }} @endif
                            </p>
                        </div>
                        <div class="flex items-center gap-3">
                            <x-status-badge :status="$commission->status" />
                            @if($commission->status === 'pending')
                                @can('finance.manage')
                                    <form method="POST" action="{{ route('finance.commissions.approve', $commission) }}">@csrf
                                        <button type="submit" class="min-h-[44px] rounded-xl bg-blue px-3 text-xs font-semibold text-white">Approve</button>
                                    </form>
                                @endcan
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
        <div class="mt-4">{{ $commissions->links() }}</div>
    @endif
</x-layouts.crm>

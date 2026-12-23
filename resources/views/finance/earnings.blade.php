<x-layouts.crm title="My earnings">
    <x-page-header title="My earnings" subtitle="Only you and the admins can see these figures." />

    <div class="mb-6 grid gap-4 sm:grid-cols-3">
        @foreach(['pending' => 'Pending approval', 'approved' => 'Approved, not yet paid', 'paid' => 'Paid'] as $key => $label)
            <div class="apple-card p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-600">{{ $label }}</p>
                <p class="mt-2 font-display text-3xl text-slate-900">{{ $payCurrency }} {{ number_format($totals[$key], 2) }}</p>
            </div>
        @endforeach
    </div>

    @if($otherCurrencies->isNotEmpty())
        <div class="apple-card mb-6 p-5">
            <p class="text-sm font-semibold text-slate-900">Commission in other currencies</p>
            <p class="mt-1 text-xs text-slate-600">These are not included in the totals above or in payslips. Payroll pays in {{ $payCurrency }}.</p>
            <ul class="mt-3 divide-y divide-slate-100 text-sm">
                @foreach($otherCurrencies as $row)
                    <li class="flex justify-between py-2"><span>{{ $row->currency }} · {{ ucfirst($row->status) }}</span><span class="font-semibold">{{ $row->currency }} {{ number_format((float) $row->total, 2) }}</span></li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid gap-6 lg:grid-cols-2">
        <section class="apple-card p-6" aria-labelledby="lines-heading">
            <h2 id="lines-heading" class="text-base font-semibold text-slate-900">Commission lines</h2>
            <ul class="mt-3 divide-y divide-slate-100 text-sm">
                @forelse($commissions as $commission)
                    <li class="flex items-center justify-between gap-3 py-2.5">
                        <span><span class="font-semibold text-slate-900">{{ $commission->application?->uid }}</span> <span class="text-slate-600">{{ $commission->currency }} {{ number_format($commission->amount, 2) }}</span></span>
                        <x-status-badge :status="$commission->status" />
                    </li>
                @empty
                    <li class="py-2.5 text-slate-600">No commission yet.</li>
                @endforelse
            </ul>
        </section>
        <section class="apple-card p-6" aria-labelledby="slips-heading">
            <h2 id="slips-heading" class="text-base font-semibold text-slate-900">Payslips</h2>
            <ul class="mt-3 divide-y divide-slate-100 text-sm">
                @forelse($logs as $log)
                    <li class="flex items-center justify-between gap-3 py-2.5">
                        <span><span class="font-semibold text-slate-900">{{ \Carbon\Carbon::createFromFormat('Y-m', $log->period)->format('F Y') }}</span> <span class="text-slate-600">net {{ $log->currency }} {{ number_format($log->net, 2) }}</span></span>
                        <a href="{{ route('finance.payroll.payslip', $log) }}" class="inline-flex min-h-[44px] items-center text-xs font-semibold text-blue hover:underline">Download</a>
                    </li>
                @empty
                    <li class="py-2.5 text-slate-600">No payslips yet.</li>
                @endforelse
            </ul>
        </section>
    </div>
</x-layouts.crm>

<x-layouts.crm title="Payroll">
    <x-page-header title="Payroll" subtitle="Monthly salary logs. A log can be edited until it is marked paid." />

    <form method="POST" action="{{ route('finance.payroll.generate') }}" class="apple-card mb-6 flex flex-wrap items-end gap-3 p-4">
        @csrf
        <label class="text-xs font-semibold text-slate-700">Month
            <input name="period" type="month" value="{{ now()->format('Y-m') }}" required class="mt-1 block rounded-lg border border-slate-200 px-3 py-2 text-sm">
        </label>
        <x-primary-button>Create salary logs</x-primary-button>
        <p class="w-full text-xs text-slate-600">Adds base salary plus approved commission not yet paid, for every consultant without a log that month.</p>
    </form>

    <x-input-error :messages="$errors->get('deductions')" class="mb-3" />

    @if($logs->isEmpty())
        <x-empty-state title="No salary logs yet" description="Set consultant pay terms, then create the month's salary logs." />
    @else
        <div class="apple-card overflow-hidden">
            <ul class="divide-y divide-slate-100">
                @foreach($logs as $log)
                    <li class="grid gap-3 p-4 lg:grid-cols-[1fr_auto] lg:items-center">
                        <div class="text-sm">
                            <p class="font-semibold text-slate-900">{{ $log->consultant->name }} · {{ \Carbon\Carbon::createFromFormat('Y-m', $log->period)->format('F Y') }}</p>
                            <p class="text-xs text-slate-600">Base {{ number_format($log->base_salary, 2) }} + commission {{ number_format($log->commission_total, 2) }} − deductions {{ number_format($log->deductions, 2) }} = <strong class="text-slate-900">{{ $log->currency }} {{ number_format($log->net, 2) }}</strong></p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <x-status-badge :status="$log->status" :tone="$log->isPaid() ? 'success' : 'warning'" />
                            @if(! $log->isPaid())
                                <form method="POST" action="{{ route('finance.payroll.update', $log) }}" class="flex items-center gap-2">
                                    @csrf @method('PUT')
                                    <label class="sr-only" for="deductions-{{ $log->id }}">Deductions</label>
                                    <input id="deductions-{{ $log->id }}" name="deductions" type="number" step="0.01" min="0" value="{{ $log->deductions }}" class="w-28 rounded-lg border border-slate-200 px-2 py-2 text-sm">
                                    <button type="submit" class="min-h-[44px] rounded-xl border border-slate-200 bg-white px-3 text-xs font-semibold text-slate-700 hover:bg-slate-50">Save</button>
                                </form>
                                <form method="POST" action="{{ route('finance.payroll.paid', $log) }}" x-data x-on:submit.prevent="confirm('Mark this salary as paid? It cannot be edited afterwards.') && $el.submit()">@csrf
                                    <button type="submit" class="min-h-[44px] rounded-xl bg-blue px-3 text-xs font-semibold text-white">Mark paid</button>
                                </form>
                            @endif
                            <a href="{{ route('finance.payroll.payslip', $log) }}" class="inline-flex min-h-[44px] items-center px-2 text-xs font-semibold text-blue hover:underline">Payslip</a>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
        <div class="mt-4">{{ $logs->links() }}</div>
    @endif
</x-layouts.crm>

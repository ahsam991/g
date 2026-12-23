<x-layouts.crm title="Invoices">
    <x-page-header title="Invoices" subtitle="Student invoices, payments and receipts.">
        @can('finance.manage')
        <x-slot:actions>
            <x-primary-button :href="route('finance.invoices.create')"><span>New invoice</span></x-primary-button>
        </x-slot:actions>
        @endcan
    </x-page-header>

    <nav class="mb-4 flex flex-wrap gap-2 text-xs font-semibold" aria-label="Filter by status">
        @foreach(['' => 'All', 'sent' => 'Unpaid', 'part_paid' => 'Part paid', 'paid' => 'Paid', 'void' => 'Void'] as $value => $label)
            <a href="{{ route('finance.invoices.index', $value ? ['status' => $value] : []) }}" class="inline-flex min-h-[44px] items-center rounded-xl px-4 {{ request('status', '') === $value ? 'bg-white text-slate-900 shadow-sm ring-1 ring-slate-200' : 'text-slate-600 hover:bg-white' }}">{{ $label }}</a>
        @endforeach
    </nav>

    @if($invoices->isEmpty())
        <x-empty-state title="No invoices" description="Create an invoice for a student's service fee or deposit." />
    @else
        <div class="apple-card overflow-hidden">
            <ul class="divide-y divide-slate-100">
                @foreach($invoices as $invoice)
                    <li class="flex flex-col gap-2 p-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="min-w-0 text-sm">
                            <a href="{{ route('finance.invoices.show', $invoice) }}" class="font-semibold text-blue hover:underline">{{ $invoice->number }}</a>
                            <p class="break-words text-xs text-slate-600">{{ $invoice->candidate->first_name }} {{ $invoice->candidate->last_name }} · issued {{ $invoice->issue_date->format('j M Y') }}</p>
                        </div>
                        <div class="flex items-center gap-3 text-sm">
                            <span class="font-semibold text-slate-900">{{ $invoice->currency }} {{ number_format($invoice->total, 2) }}</span>
                            <x-status-badge :status="['sent' => 'awaiting_payment', 'part_paid' => 'part_paid', 'paid' => 'paid', 'void' => 'void'][$invoice->status] ?? $invoice->status" :tone="['sent' => 'warning', 'part_paid' => 'info', 'paid' => 'success', 'void' => 'neutral'][$invoice->status] ?? null" />
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
        <div class="mt-4">{{ $invoices->links() }}</div>
    @endif
</x-layouts.crm>

<x-layouts.portal title="Invoices">
    <h1 class="text-3xl">Invoices</h1>
    <ul class="mt-6 space-y-3">
        @forelse($invoices as $invoice)
            <li class="apple-card flex flex-wrap items-center justify-between gap-3 p-4">
                <span class="text-sm">
                    <span class="block font-semibold text-slate-900">{{ $invoice->number }} · {{ $invoice->currency }} {{ number_format($invoice->total, 2) }}</span>
                    <span class="text-slate-600">Issued {{ $invoice->issue_date->format('j M Y') }} · {{ $invoice->status === 'paid' ? 'Paid' : 'Balance '.$invoice->currency.' '.number_format($invoice->balance(), 2) }}</span>
                </span>
                <a href="{{ route('finance.invoices.pdf', $invoice) }}" class="inline-flex min-h-[44px] items-center rounded-xl border border-slate-300 bg-white px-4 text-sm font-semibold text-slate-800 hover:bg-slate-50">Download PDF</a>
            </li>
        @empty
            <li class="text-sm text-slate-600">You have no invoices.</li>
        @endforelse
    </ul>
</x-layouts.portal>

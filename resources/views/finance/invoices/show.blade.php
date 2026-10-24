<x-layouts.crm :title="$invoice->number">
    <x-page-header :title="$invoice->number" :subtitle="$invoice->candidate->first_name.' '.$invoice->candidate->last_name.' · '.$invoice->candidate->uid">
        <x-slot:actions>
            <a href="{{ route('finance.invoices.pdf', $invoice) }}" class="inline-flex min-h-[44px] items-center rounded-xl border border-slate-200 bg-white px-4 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50">Download PDF</a>
            @can('finance.manage')
                @if($invoice->status !== 'void' && (float) $invoice->paid_total === 0.0)
                    <form method="POST" action="{{ route('finance.invoices.void', $invoice) }}" x-data x-on:submit.prevent="confirm('Void this invoice?') && $el.submit()">@csrf
                        <button type="submit" class="min-h-[44px] px-3 text-xs font-semibold text-red-700 hover:underline">Void</button>
                    </form>
                @endif
            @endcan
        </x-slot:actions>
    </x-page-header>

    <div class="grid gap-6 lg:grid-cols-3">
        <section class="apple-card p-6 lg:col-span-2" aria-labelledby="lines-heading">
            <div class="flex items-center justify-between">
                <h2 id="lines-heading" class="text-base font-semibold text-slate-900">Lines</h2>
                <x-status-badge :status="['sent' => 'awaiting_payment', 'part_paid' => 'part_paid', 'paid' => 'paid', 'void' => 'void'][$invoice->status] ?? $invoice->status" :tone="['sent' => 'warning', 'part_paid' => 'info', 'paid' => 'success', 'void' => 'neutral'][$invoice->status] ?? null" />
            </div>
            <ul class="mt-3 divide-y divide-slate-100 text-sm">
                @foreach($invoice->items as $item)
                    <li class="flex justify-between gap-3 py-2.5">
                        <span class="text-slate-800">{{ $item->description }} <span class="text-slate-500">× {{ rtrim(rtrim(number_format($item->quantity, 2), '0'), '.') }}</span></span>
                        <span class="font-semibold text-slate-900">{{ number_format($item->amount, 2) }}</span>
                    </li>
                @endforeach
            </ul>
            <dl class="mt-4 space-y-1 border-t border-slate-200 pt-3 text-sm">
                <div class="flex justify-between"><dt class="text-slate-600">Total</dt><dd class="font-semibold">{{ $invoice->currency }} {{ number_format($invoice->total, 2) }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-600">Paid</dt><dd>{{ $invoice->currency }} {{ number_format($invoice->paid_total, 2) }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-600">Balance</dt><dd class="font-semibold">{{ $invoice->currency }} {{ number_format($invoice->balance(), 2) }}</dd></div>
            </dl>
        </section>

        <section class="apple-card p-6" aria-labelledby="payments-heading">
            <h2 id="payments-heading" class="text-base font-semibold text-slate-900">Payments</h2>
            <ul class="mt-3 divide-y divide-slate-100 text-sm">
                @forelse($invoice->payments as $payment)
                    <li class="py-2.5">
                        <span class="block font-semibold text-slate-900">{{ $invoice->currency }} {{ number_format($payment->amount, 2) }}</span>
                        <span class="text-xs text-slate-600">{{ $payment->paid_on->format('j M Y') }} · {{ App\Models\Payment::METHODS[$payment->method] ?? $payment->method }}{{ $payment->reference ? ' · '.$payment->reference : '' }}</span>
                    </li>
                @empty
                    <li class="py-2.5 text-slate-600">No payments yet.</li>
                @endforelse
            </ul>

            @can('finance.manage')
                @if(! in_array($invoice->status, ['paid', 'void'], true))
                    <form method="POST" action="{{ route('finance.invoices.payments.store', $invoice) }}" class="mt-4 grid gap-3 border-t border-slate-100 pt-4">
                        @csrf
                        <h3 class="text-sm font-semibold text-slate-900">Record a payment</h3>
                        <x-input-error :messages="$errors->get('amount')" />
                        <label class="text-xs font-semibold text-slate-700">Amount
                            <input name="amount" type="number" step="0.01" min="0.01" max="{{ $invoice->balance() }}" value="{{ old('amount', $invoice->balance()) }}" required class="mt-1 block w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
                        </label>
                        <label class="text-xs font-semibold text-slate-700">Date
                            <input name="paid_on" type="date" value="{{ old('paid_on', now()->toDateString()) }}" max="{{ now()->toDateString() }}" required class="mt-1 block w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
                        </label>
                        <label class="text-xs font-semibold text-slate-700">Method
                            <select name="method" class="mt-1 block w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
                                @foreach(App\Models\Payment::METHODS as $value => $label)
                                    <option value="{{ $value }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label class="text-xs font-semibold text-slate-700">Reference
                            <input name="reference" maxlength="100" value="{{ old('reference') }}" class="mt-1 block w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
                        </label>
                        <x-primary-button>Record payment</x-primary-button>
                    </form>
                @endif
            @endcan
        </section>
    </div>
</x-layouts.crm>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ $invoice->number }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1a1a1a; }
        h1 { font-size: 22px; margin: 0 0 4px; }
        .muted { color: #555; }
        table { width: 100%; border-collapse: collapse; margin-top: 18px; }
        th, td { padding: 8px 6px; border-bottom: 1px solid #e8e4df; text-align: left; }
        th { font-size: 11px; text-transform: uppercase; color: #555; }
        .right { text-align: right; }
        .totals td { border: 0; padding: 4px 6px; }
        .stamp { display: inline-block; margin-top: 16px; padding: 4px 10px; border: 2px solid #2e6b4f; color: #2e6b4f; font-weight: bold; }
    </style>
</head>
<body>
    <table style="margin-top:0"><tr>
        <td style="border:0;padding:0">
            <h1>{{ settings('company.legal_name', settings('company.name', config('app.name'))) }}</h1>
            <div class="muted">{{ settings('company.address_london') }}</div>
            <div class="muted">{{ settings('company.email') }}</div>
        </td>
        <td class="right" style="border:0;padding:0">
            <h1>Invoice</h1>
            <div>{{ $invoice->number }}</div>
            <div class="muted">Issued {{ $invoice->issue_date->format('j M Y') }}</div>
            @if($invoice->due_date)<div class="muted">Due {{ $invoice->due_date->format('j M Y') }}</div>@endif
        </td>
    </tr></table>

    <p style="margin-top:18px"><strong>Billed to</strong><br>{{ $invoice->candidate->first_name }} {{ $invoice->candidate->last_name }} ({{ $invoice->candidate->uid }})<br><span class="muted">{{ $invoice->candidate->email }}</span></p>

    <table>
        <thead><tr><th>Description</th><th class="right">Qty</th><th class="right">Unit price</th><th class="right">Amount</th></tr></thead>
        <tbody>
            @foreach($invoice->items as $item)
                <tr><td>{{ $item->description }}</td><td class="right">{{ rtrim(rtrim(number_format($item->quantity, 2), '0'), '.') }}</td><td class="right">{{ number_format($item->unit_price, 2) }}</td><td class="right">{{ number_format($item->amount, 2) }}</td></tr>
            @endforeach
        </tbody>
    </table>
    <table class="totals">
        <tr><td class="right">Total</td><td class="right" style="width:120px"><strong>{{ $invoice->currency }} {{ number_format($invoice->total, 2) }}</strong></td></tr>
        <tr><td class="right">Paid</td><td class="right">{{ $invoice->currency }} {{ number_format($invoice->paid_total, 2) }}</td></tr>
        <tr><td class="right">Balance due</td><td class="right"><strong>{{ $invoice->currency }} {{ number_format($invoice->balance(), 2) }}</strong></td></tr>
    </table>
    @if($invoice->status === 'paid')<div class="stamp">PAID IN FULL</div>@endif
    @if($invoice->notes)<p class="muted" style="margin-top:18px">{{ $invoice->notes }}</p>@endif
</body>
</html>

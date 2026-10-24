<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Payslip {{ $log->period }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1a1a1a; }
        h1 { font-size: 20px; margin: 0 0 4px; }
        .muted { color: #555; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { padding: 7px 6px; border-bottom: 1px solid #e8e4df; text-align: left; }
        .right { text-align: right; }
    </style>
</head>
<body>
    <h1>{{ settings('company.legal_name', settings('company.name', config('app.name'))) }}</h1>
    <div class="muted">Payslip for {{ \Carbon\Carbon::createFromFormat('Y-m', $log->period)->format('F Y') }}</div>
    <p style="margin-top:14px"><strong>{{ $log->consultant->name }}</strong><br><span class="muted">{{ $log->consultant->email }}</span></p>

    <table>
        <tr><td>Base salary</td><td class="right">{{ $log->currency }} {{ number_format($log->base_salary, 2) }}</td></tr>
        <tr><td>Commission</td><td class="right">{{ $log->currency }} {{ number_format($log->commission_total, 2) }}</td></tr>
        <tr><td>Deductions</td><td class="right">- {{ $log->currency }} {{ number_format($log->deductions, 2) }}</td></tr>
        <tr><td><strong>Net pay</strong></td><td class="right"><strong>{{ $log->currency }} {{ number_format($log->net, 2) }}</strong></td></tr>
    </table>

    @if($log->commissions->isNotEmpty())
        <table>
            <tr><th>Commission lines</th><th class="right">Amount</th></tr>
            @foreach($log->commissions as $line)
                <tr><td>{{ $line->application?->uid }} ({{ rtrim(rtrim(number_format($line->rate_percent, 2), '0'), '.') }}% of {{ number_format($line->university_commission, 2) }})</td><td class="right">{{ number_format($line->amount, 2) }}</td></tr>
            @endforeach
        </table>
    @endif

    <p class="muted" style="margin-top:16px">Status: {{ $log->isPaid() ? 'Paid on '.$log->paid_at->format('j M Y') : 'Not yet paid' }}{{ $log->notes ? ' · '.$log->notes : '' }}</p>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ $invoice->invoice_number }}</title>
    <style>
        body{font-family:'Segoe UI',Arial,sans-serif;color:#2b2b2b;max-width:800px;margin:0 auto;padding:40px}
        .head{display:flex;justify-content:space-between;border-bottom:3px solid #019ba5;padding-bottom:20px;margin-bottom:30px}
        .brand{font-size:28px;font-weight:700;color:#111111}.brand span{color:#019ba5}
        h1{font-size:24px;margin:0}
        table{width:100%;border-collapse:collapse;margin:20px 0}
        th{background:#111111;color:#fff;text-align:left;padding:10px}
        td{padding:10px;border-bottom:1px solid #eee}
        .totals{text-align:right;margin-top:20px}
        .totals p{margin:4px 0}.totals .grand{font-size:20px;font-weight:700;color:#111111}
        .meta{display:flex;justify-content:space-between;margin-bottom:20px}
        @media print{.no-print{display:none}}
        .btn{background:#019ba5;color:#fff;padding:10px 20px;border:none;border-radius:6px;cursor:pointer}
    </style>
</head>
<body onload="window.print()">
    <div class="no-print" style="text-align:right;margin-bottom:14px"><button class="btn" onclick="window.print()">Print / Save as PDF</button></div>
    <div class="head">
        <div><div class="brand">Valour<span>Chambers</span></div><small>{{ $settings['contact_address'] ?? '45 New Avenue, Boston' }}</small></div>
        <div style="text-align:right"><h1>INVOICE</h1><div>{{ $invoice->invoice_number }}</div></div>
    </div>
    <div class="meta">
        <div><strong>Bill To:</strong><br>{{ $invoice->client?->name }}<br>{{ $invoice->client?->email }}<br>{{ $invoice->client?->address }}</div>
        <div style="text-align:right"><strong>Issue Date:</strong> {{ optional($invoice->issue_date)->format('M d, Y') }}<br><strong>Due Date:</strong> {{ optional($invoice->due_date)->format('M d, Y') }}<br><strong>Matter:</strong> {{ $invoice->matter?->matter_ref ?? '—' }}</div>
    </div>
    <table>
        <thead><tr><th>Description</th><th>Qty</th><th>Unit Price</th><th>Amount</th></tr></thead>
        <tbody>
        @foreach($invoice->items as $item)
            <tr><td>{{ $item->description }}</td><td>{{ $item->quantity }}</td><td>${{ number_format($item->unit_price,2) }}</td><td>${{ number_format($item->amount,2) }}</td></tr>
        @endforeach
        </tbody>
    </table>
    <div class="totals">
        <p>Subtotal: ${{ number_format($invoice->subtotal,2) }}</p>
        <p>Tax: ${{ number_format($invoice->tax,2) }}</p>
        <p>Discount: -${{ number_format($invoice->discount,2) }}</p>
        <p class="grand">Total: ${{ number_format($invoice->total,2) }}</p>
        <p>Amount Paid: ${{ number_format($invoice->amount_paid,2) }}</p>
        <p><strong>Balance Due: ${{ number_format($invoice->total-$invoice->amount_paid,2) }}</strong></p>
    </div>
    @if($invoice->notes)<p style="margin-top:30px"><strong>Notes:</strong> {{ $invoice->notes }}</p>@endif
    <p style="text-align:center;margin-top:40px;color:#888">Thank you for your business — Valour Chambers</p>
</body>
</html>

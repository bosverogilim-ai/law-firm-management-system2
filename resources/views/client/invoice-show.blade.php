@extends('layouts.client')
@section('title', $invoice->invoice_number)
@section('heading', 'Invoice')

@section('content')
<div class="page-head"><h1>{{ $invoice->invoice_number }}</h1>
    <div class="toolbar">
        <span class="badge badge-{{ ['paid'=>'green','partial'=>'amber','overdue'=>'red'][$invoice->status] ?? 'blue' }}">{{ ucfirst($invoice->status) }}</span>
        <a href="{{ route('client.invoices') }}" class="btn btn-light"><i class="ti-arrow-left"></i> Back</a>
    </div>
</div>
<div class="panel"><div class="panel-body">
    <div style="display:flex;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:14px">
        <div><strong>Matter:</strong> {{ $invoice->matter?->title ?? '—' }}</div>
        <div style="text-align:right"><strong>Issued:</strong> {{ optional($invoice->issue_date)->format('M d, Y') }}<br><strong>Due:</strong> {{ optional($invoice->due_date)->format('M d, Y') }}</div>
    </div>
    <table class="table">
        <thead><tr><th>Description</th><th>Qty</th><th>Unit</th><th>Amount</th></tr></thead>
        <tbody>
        @foreach($invoice->items as $item)
            <tr><td>{{ $item->description }}</td><td>{{ $item->quantity }}</td><td>${{ number_format($item->unit_price,2) }}</td><td>${{ number_format($item->amount,2) }}</td></tr>
        @endforeach
        </tbody>
    </table>
    <div style="text-align:right;margin-top:16px">
        <p>Subtotal: ${{ number_format($invoice->subtotal,2) }} &nbsp; Tax: ${{ number_format($invoice->tax,2) }}</p>
        <h3>Total: ${{ number_format($invoice->total,2) }}</h3>
        <p style="color:#2e9e6b">Paid: ${{ number_format($invoice->amount_paid,2) }}</p>
        <p style="color:#d9534f"><strong>Balance Due: ${{ number_format($invoice->total-$invoice->amount_paid,2) }}</strong></p>
    </div>
    @if($invoice->payments->count())
        <h3 style="margin-top:20px">Payment History</h3>
        <table class="table"><tbody>
        @foreach($invoice->payments as $p)
            <tr><td>{{ $p->payment_ref }}</td><td>{{ $p->paid_on->format('M d, Y') }}</td><td>{{ ucfirst(str_replace('_',' ',$p->method)) }}</td><td>${{ number_format($p->amount,2) }}</td></tr>
        @endforeach
        </tbody></table>
    @endif
</div></div>
@endsection

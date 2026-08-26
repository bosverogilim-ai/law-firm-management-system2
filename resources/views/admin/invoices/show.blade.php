@extends('layouts.admin')
@section('title', $invoice->invoice_number)
@section('heading', 'Invoice')

@section('content')
<div class="page-head"><h1>{{ $invoice->invoice_number }}</h1>
    <div class="toolbar">
        <a href="{{ route('admin.invoices.print',$invoice) }}" target="_blank" class="btn btn-light"><i class="ti-printer"></i> Print / PDF</a>
        <form method="POST" action="{{ route('admin.invoices.email',$invoice) }}" style="display:inline">@csrf<button class="btn btn-navy"><i class="ti-email"></i> Email to Client</button></form>
        <span class="badge badge-{{ ['paid'=>'green','partial'=>'amber','overdue'=>'red'][$invoice->status] ?? 'blue' }}">{{ ucfirst($invoice->status) }}</span>
    </div>
</div>
<div class="grid-2">
    <div class="panel"><div class="panel-head"><h2>Invoice Details</h2></div><div class="panel-body">
        <p><strong>Client:</strong> {{ $invoice->client?->name }}</p>
        <p><strong>Matter:</strong> {{ $invoice->matter?->title ?? '—' }}</p>
        <p><strong>Issued:</strong> {{ optional($invoice->issue_date)->format('M d, Y') }}</p>
        <p><strong>Due:</strong> {{ optional($invoice->due_date)->format('M d, Y') }}</p>
        <table class="table" style="margin-top:14px">
            <thead><tr><th>Description</th><th>Qty</th><th>Unit</th><th>Amount</th></tr></thead>
            <tbody>
            @foreach($invoice->items as $item)
                <tr><td>{{ $item->description }}</td><td>{{ $item->quantity }}</td><td>${{ number_format($item->unit_price,2) }}</td><td>${{ number_format($item->amount,2) }}</td></tr>
            @endforeach
            </tbody>
        </table>
        <div style="text-align:right;margin-top:14px">
            <p>Subtotal: ${{ number_format($invoice->subtotal,2) }}</p>
            <p>Tax: ${{ number_format($invoice->tax,2) }}</p>
            <p>Discount: -${{ number_format($invoice->discount,2) }}</p>
            <h3>Total: ${{ number_format($invoice->total,2) }}</h3>
            <p style="color:#2e9e6b">Paid: ${{ number_format($invoice->amount_paid,2) }}</p>
            <p style="color:#d9534f"><strong>Balance: ${{ number_format($invoice->total-$invoice->amount_paid,2) }}</strong></p>
        </div>
    </div></div>

    <div>
        <div class="panel"><div class="panel-head"><h2>Record Payment</h2></div><div class="panel-body">
            <form method="POST" action="{{ route('admin.invoices.payments',$invoice) }}">
                @csrf
                <div class="form-row"><label>Amount</label><input type="number" step="0.01" name="amount" value="{{ $invoice->total-$invoice->amount_paid }}" required></div>
                <div class="form-row"><label>Date</label><input type="date" name="paid_on" value="{{ date('Y-m-d') }}" required></div>
                <div class="form-row"><label>Method</label><select name="method"><option value="bank_transfer">Bank Transfer</option><option value="card">Card</option><option value="cash">Cash</option><option value="cheque">Cheque</option></select></div>
                <div class="form-row"><label>Reference</label><input type="text" name="reference"></div>
                <button class="btn btn-primary">Record Payment</button>
            </form>
        </div></div>
        <div class="panel"><div class="panel-head"><h2>Payment History</h2></div>
            <table class="table"><tbody>
            @forelse($invoice->payments as $p)
                <tr><td>{{ $p->payment_ref }}</td><td>{{ $p->paid_on->format('M d') }}</td><td>${{ number_format($p->amount,2) }}</td></tr>
            @empty<tr><td class="empty">No payments</td></tr>@endforelse
            </tbody></table>
        </div>
    </div>
</div>
@endsection

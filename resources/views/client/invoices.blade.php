@extends('layouts.client')
@section('title', 'Invoices')
@section('heading', 'Invoices &amp; Payments')

@section('content')
<div class="panel">
    <table class="table">
        <thead><tr><th>Invoice</th><th>Issued</th><th>Total</th><th>Paid</th><th>Balance</th><th>Status</th><th></th></tr></thead>
        <tbody>
        @forelse($invoices as $inv)
            <tr>
                <td><strong>{{ $inv->invoice_number }}</strong></td>
                <td>{{ optional($inv->issue_date)->format('M d, Y') }}</td>
                <td>${{ number_format($inv->total,2) }}</td>
                <td>${{ number_format($inv->amount_paid,2) }}</td>
                <td>${{ number_format($inv->total-$inv->amount_paid,2) }}</td>
                <td><span class="badge badge-{{ ['paid'=>'green','partial'=>'amber','overdue'=>'red'][$inv->status] ?? 'blue' }}">{{ ucfirst($inv->status) }}</span></td>
                <td style="text-align:right"><a href="{{ route('client.invoices.show',$inv) }}" class="btn btn-light btn-sm">View</a></td>
            </tr>
        @empty
            <tr><td colspan="7" class="empty"><i class="ti-receipt"></i>No invoices</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
{{ $invoices->links() }}
@endsection

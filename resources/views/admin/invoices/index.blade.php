@extends('layouts.admin')
@section('title', 'Invoices')
@section('heading', 'Invoices &amp; Billing')

@section('content')
<div class="page-head"><h1>Invoices</h1>
    <a href="{{ route('admin.invoices.create') }}" class="btn btn-primary"><i class="ti-plus"></i> New Invoice</a>
</div>
<div class="stat-grid">
    <div class="stat-card"><div class="ic" style="background:#3b7ddd"><i class="ti-receipt"></i></div><div><div class="v">${{ number_format($totals['billed'],0) }}</div><div class="l">Total Billed</div></div></div>
    <div class="stat-card"><div class="ic" style="background:#2e9e6b"><i class="ti-wallet"></i></div><div><div class="v">${{ number_format($totals['collected'],0) }}</div><div class="l">Collected</div></div></div>
    <div class="stat-card"><div class="ic" style="background:#d9534f"><i class="ti-alert"></i></div><div><div class="v">${{ number_format($totals['outstanding'],0) }}</div><div class="l">Outstanding</div></div></div>
</div>
<div class="panel">
    <table class="table">
        <thead><tr><th>Invoice</th><th>Client</th><th>Issued</th><th>Total</th><th>Paid</th><th>Balance</th><th>Status</th></tr></thead>
        <tbody>
        @forelse($invoices as $inv)
            <tr>
                <td><a href="{{ route('admin.invoices.show',$inv) }}"><strong>{{ $inv->invoice_number }}</strong></a></td>
                <td>{{ $inv->client?->name }}</td>
                <td>{{ optional($inv->issue_date)->format('M d, Y') }}</td>
                <td>${{ number_format($inv->total,2) }}</td>
                <td>${{ number_format($inv->amount_paid,2) }}</td>
                <td>${{ number_format($inv->total-$inv->amount_paid,2) }}</td>
                <td><span class="badge badge-{{ ['paid'=>'green','partial'=>'amber','overdue'=>'red','sent'=>'blue','draft'=>'gray','cancelled'=>'gray'][$inv->status] ?? 'gray' }}">{{ ucfirst($inv->status) }}</span></td>
            </tr>
        @empty
            <tr><td colspan="7" class="empty"><i class="ti-receipt"></i>No invoices yet</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
{{ $invoices->links() }}
@endsection

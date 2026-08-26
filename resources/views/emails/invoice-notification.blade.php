@extends('emails.layout')
@section('body')
    <h2 style="margin-top:0;color:#111111">Invoice {{ $invoice->invoice_number }}</h2>
    <p>Dear {{ $invoice->client?->name }},</p>
    <p>Please find the summary of your invoice below. You can view the full invoice and payment history in your client portal.</p>
    <table role="presentation" cellpadding="6" style="font-size:14px">
        <tr><td><strong>Invoice:</strong></td><td>{{ $invoice->invoice_number }}</td></tr>
        <tr><td><strong>Issue date:</strong></td><td>{{ optional($invoice->issue_date)->format('M d, Y') }}</td></tr>
        <tr><td><strong>Due date:</strong></td><td>{{ optional($invoice->due_date)->format('M d, Y') }}</td></tr>
        <tr><td><strong>Total:</strong></td><td>${{ number_format($invoice->total, 2) }}</td></tr>
        <tr><td><strong>Balance due:</strong></td><td>${{ number_format($invoice->total - $invoice->amount_paid, 2) }}</td></tr>
    </table>
    <p style="text-align:center;margin:24px 0">
        <a href="{{ route('client.invoices.show', $invoice) }}" style="background:#019ba5;color:#fff;padding:12px 26px;border-radius:6px;text-decoration:none;font-weight:600">View Invoice</a>
    </p>
    <p style="color:#8a91a5">— Valour Chambers Accounts</p>
@endsection

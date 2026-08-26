@extends('emails.layout')
@section('body')
    <h2 style="margin-top:0;color:#111111">New Contact Enquiry</h2>
    <p>A new enquiry has been submitted via the website.</p>
    <table role="presentation" cellpadding="6" style="font-size:14px">
        <tr><td><strong>Name:</strong></td><td>{{ $enquiry->name }}</td></tr>
        <tr><td><strong>Email:</strong></td><td>{{ $enquiry->email }}</td></tr>
        <tr><td><strong>Phone:</strong></td><td>{{ $enquiry->phone ?? '—' }}</td></tr>
        <tr><td><strong>Subject:</strong></td><td>{{ $enquiry->subject ?? '—' }}</td></tr>
    </table>
    <p style="background:#f7f8fa;border-left:3px solid #019ba5;padding:12px 16px;border-radius:4px">{{ $enquiry->message }}</p>
@endsection

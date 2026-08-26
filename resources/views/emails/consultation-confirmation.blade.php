@extends('emails.layout')
@section('body')
    <h2 style="margin-top:0;color:#111111">Consultation Request Received</h2>
    <p>Dear {{ $booking->name }},</p>
    <p>Thank you for requesting a consultation with Valour Chambers. We have received your request and our team will contact you to confirm a time.</p>
    <table role="presentation" cellpadding="6" style="font-size:14px">
        <tr><td><strong>Practice area:</strong></td><td>{{ $booking->practiceArea?->title ?? 'General' }}</td></tr>
        <tr><td><strong>Preferred date:</strong></td><td>{{ optional($booking->preferred_date)->format('M d, Y') ?? 'To be arranged' }}</td></tr>
        <tr><td><strong>Preferred time:</strong></td><td>{{ $booking->preferred_time ?? 'To be arranged' }}</td></tr>
    </table>
    <p>We look forward to assisting you.</p>
    <p style="color:#8a91a5">— The Valour Chambers Team</p>
@endsection

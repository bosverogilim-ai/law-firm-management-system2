@extends('emails.layout')
@section('body')
    <h2 style="margin-top:0;color:#111111">Thank you, {{ $enquiry->name }}</h2>
    <p>We have received your enquiry and a member of our team will be in touch with you shortly.</p>
    <p style="background:#f7f8fa;border-left:3px solid #019ba5;padding:12px 16px;border-radius:4px">
        <strong>Your message:</strong><br>{{ $enquiry->message }}
    </p>
    <p>If your matter is urgent, please call us on {{ \App\Models\SiteSetting::get('contact_phone', '+1 800 555 0100') }}.</p>
    <p style="color:#8a91a5">— The Valour Chambers Team</p>
@endsection

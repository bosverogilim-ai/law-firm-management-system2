@extends('layouts.app')
@section('title', 'Book a Consultation')

@php
    $sections = $sections ?? collect();
    $sec = fn ($k) => $sections->get($k);
    $vis = fn ($k) => ! $sections->has($k) || optional($sections->get($k))->is_active;
@endphp

@section('content')

@include('partials.page-banner', ['pageKey' => 'consultation', 'defaultTitle' => 'Free Consultation', 'defaultSubtitle' => 'Tell us about your matter and our team will be in touch.'])

<div class="contact-page-section section-padding">
    <div class="container">
        @if(session('success'))
            <div class="alert" style="background:#e6f7ee;color:#1e7e51;padding:14px 18px;border-radius:8px;margin-bottom:24px">{{ session('success') }}</div>
        @endif
        <div class="row">
            <div class="col col-lg-8 col-12">
                @php $sf = $sec('form'); @endphp
                <div class="section-title-s2" style="margin-bottom:24px">
                    <div class="icon"><i class="fi flaticon-balance"></i></div>
                    <span>{{ optional($sf)->subtitle ?: 'Consultation Request' }}</span>
                    <h2>{{ optional($sf)->title ?: 'Request a Free Consultation' }}</h2>
                    @if(optional($sf)->body)<p>{{ $sf->body }}</p>@endif
                </div>
                <div class="contact-form-area">
                    <form method="POST" action="{{ route('consultation.submit') }}" class="contact-form row">
                        @csrf
                        <div class="col col-md-6"><div class="form-field" style="margin-bottom:18px"><input type="text" name="name" value="{{ old('name') }}" placeholder="Your Name *" required></div></div>
                        <div class="col col-md-6"><div class="form-field" style="margin-bottom:18px"><input type="email" name="email" value="{{ old('email') }}" placeholder="Your Email *" required></div></div>
                        <div class="col col-md-6"><div class="form-field" style="margin-bottom:18px"><input type="text" name="phone" value="{{ old('phone') }}" placeholder="Phone"></div></div>
                        <div class="col col-md-6"><div class="form-field" style="margin-bottom:18px">
                            <select name="practice_area_id" class="form-control">
                                <option value="">Select Practice Area</option>
                                @foreach($practiceAreas as $pa)<option value="{{ $pa->id }}" {{ old('practice_area_id')==$pa->id?'selected':'' }}>{{ $pa->title }}</option>@endforeach
                            </select>
                        </div></div>
                        <div class="col col-md-6"><div class="form-field" style="margin-bottom:18px">
                            <select name="attorney_id" class="form-control">
                                <option value="">Preferred Attorney (optional)</option>
                                @foreach($attorneys as $a)<option value="{{ $a->id }}">{{ $a->name }}</option>@endforeach
                            </select>
                        </div></div>
                        <div class="col col-md-6"><div class="form-field" style="margin-bottom:18px"><input type="date" name="preferred_date" value="{{ old('preferred_date') }}"></div></div>
                        <div class="col col-12"><div class="form-field" style="margin-bottom:18px"><textarea name="message" placeholder="Briefly describe your matter">{{ old('message') }}</textarea></div></div>
                        <div class="col col-12"><div class="submit-area"><button type="submit" class="theme-btn">Request Consultation</button></div></div>
                    </form>
                </div>
            </div>
            <div class="col col-lg-4 col-12">
                @php $sw = $sec('widget'); @endphp
                <div class="contact-info-widget" style="background:#111111;color:#fff;padding:30px;border-radius:8px">
                    <h3 style="color:#fff">{{ optional($sw)->title ?: 'Why Valour Chambers?' }}</h3>
                    <ul style="list-style:none;padding:0;line-height:2.2">
                        <li><i class="ti-check" style="color:#019ba5"></i> {{ optional($sw)->extra('point1') ?: 'Free, no-obligation consultation' }}</li>
                        <li><i class="ti-check" style="color:#019ba5"></i> {{ optional($sw)->extra('point2') ?: 'Experienced, dedicated attorneys' }}</li>
                        <li><i class="ti-check" style="color:#019ba5"></i> {{ optional($sw)->extra('point3') ?: 'Transparent fees' }}</li>
                        <li><i class="ti-check" style="color:#019ba5"></i> {{ optional($sw)->extra('point4') ?: 'Secure online client portal' }}</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

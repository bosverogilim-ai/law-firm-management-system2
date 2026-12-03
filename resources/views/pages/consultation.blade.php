@extends('layouts.app')
@section('title', 'Ön Görüşme Talebi')

@php
    $sections = $sections ?? collect();
    $sec = fn ($k) => $sections->get($k);
    $vis = fn ($k) => ! $sections->has($k) || optional($sections->get($k))->is_active;
@endphp

@section('content')

@include('partials.page-banner', ['pageKey' => 'consultation', 'defaultTitle' => 'Ön Görüşme ve Hukuki Değerlendirme', 'defaultSubtitle' => 'Hukuki sürecinizle ilgili bilgileri paylaşın, avukatlarımız en kısa sürede sizinle iletişime geçsin.'])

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
                    <span>{{ optional($sf)->subtitle ?: 'Görüşme Talebi' }}</span>
                    <h2>{{ optional($sf)->title ?: 'Ön Görüşme Talebi Oluşturun' }}</h2>
                    @if(optional($sf)->body)<p>{{ $sf->body }}</p>@endif
                </div>
                <div class="contact-form-area">
                    <form method="POST" action="{{ route('consultation.submit') }}" class="contact-form row">
                        @csrf
                        <div class="col col-md-6"><div class="form-field" style="margin-bottom:18px"><input type="text" name="name" value="{{ old('name') }}" placeholder="Adınız Soyadınız *" required></div></div>
                        <div class="col col-md-6"><div class="form-field" style="margin-bottom:18px"><input type="email" name="email" value="{{ old('email') }}" placeholder="E-posta Adresiniz *" required></div></div>
                        <div class="col col-md-6"><div class="form-field" style="margin-bottom:18px"><input type="text" name="phone" value="{{ old('phone') }}" placeholder="Telefon Numaranız"></div></div>
                        <div class="col col-md-6"><div class="form-field" style="margin-bottom:18px">
                            <select name="practice_area_id" class="form-control">
                                <option value="">Çalışma Alanı Seçiniz</option>
                                @foreach($practiceAreas as $pa)<option value="{{ $pa->id }}" {{ old('practice_area_id')==$pa->id?'selected':'' }}>{{ $pa->title }}</option>@endforeach
                            </select>
                        </div></div>
                        <div class="col col-md-6"><div class="form-field" style="margin-bottom:18px">
                            <select name="attorney_id" class="form-control">
                                <option value="">Tercih Edilen Avukat (İsteğe Bağlı)</option>
                                @foreach($attorneys as $a)<option value="{{ $a->id }}">{{ $a->name }}</option>@endforeach
                            </select>
                        </div></div>
                        <div class="col col-md-6"><div class="form-field" style="margin-bottom:18px"><input type="date" name="preferred_date" value="{{ old('preferred_date') }}"></div></div>
                        <div class="col col-12"><div class="form-field" style="margin-bottom:18px"><textarea name="message" placeholder="Hukuki konunuzu kısaca özetleyiniz...">{{ old('message') }}</textarea></div></div>
                        <div class="col col-12"><div class="submit-area"><button type="submit" class="theme-btn">Görüşme Talebi Gönder</button></div></div>
                    </form>
                </div>
            </div>
            <div class="col col-lg-4 col-12">
                @php $sw = $sec('widget'); @endphp
                <div class="contact-info-widget" style="background:#111111;color:#fff;padding:30px;border-radius:8px">
                    <h3 style="color:#fff">{{ optional($sw)->title ?: 'Neden Atmaca Hukuk Bürosu?' }}</h3>
                    <ul style="list-style:none;padding:0;line-height:2.2">
                        <li><i class="ti-check" style="color:#019ba5"></i> {{ optional($sw)->extra('point1') ?: 'Planlı ve şeffaf ön görüşme süreci' }}</li>
                        <li><i class="ti-check" style="color:#019ba5"></i> {{ optional($sw)->extra('point2') ?: 'Alanında yetkin ve özenli hukuki takip' }}</li>
                        <li><i class="ti-check" style="color:#019ba5"></i> {{ optional($sw)->extra('point3') ?: 'Avukatlık Asgari Ücret Tarifesi kapsamında şeffaf bilgilendirme' }}</li>
                        <li><i class="ti-check" style="color:#019ba5"></i> {{ optional($sw)->extra('point4') ?: 'Güvenli çevrimiçi müvekkil portalı erişimi' }}</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

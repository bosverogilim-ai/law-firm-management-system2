@extends('layouts.app')
@section('title', $attorney->name)

@section('content')
@include('partials.page-title', ['title' => $attorney->name, 'subtitle' => $attorney->title])

<div class="team-single-section section-padding">
    <div class="container">
        <div class="row">
            <div class="col col-lg-4 col-12">
                <div class="team-single-img">
                    <img src="{{ media_url($attorney->photo, 'assets/images/team-single/img-1.jpg') }}" alt="{{ $attorney->name }}" style="width:100%;border-radius:8px">
                    <div class="social" style="margin-top:18px">
                        <ul class="clearfix" style="list-style:none;display:flex;gap:12px;padding:0">
                            @if($attorney->facebook)<li><a href="{{ $attorney->facebook }}" target="_blank" rel="noopener"><i class="ti-facebook"></i></a></li>@endif
                            @if($attorney->twitter)<li><a href="{{ $attorney->twitter }}" target="_blank" rel="noopener"><i class="ti-twitter-alt"></i></a></li>@endif
                            @if($attorney->linkedin)<li><a href="{{ $attorney->linkedin }}" target="_blank" rel="noopener"><i class="ti-linkedin"></i></a></li>@endif
                            @if($attorney->instagram)<li><a href="{{ $attorney->instagram }}" target="_blank" rel="noopener"><i class="ti-instagram"></i></a></li>@endif
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col col-lg-8 col-12">
                <div class="team-single-content">
                    <h2>{{ $attorney->name }}</h2>
                    <span class="title" style="color:#019ba5;font-weight:600">{{ $attorney->title }}</span>
                    <ul style="list-style:none;padding:0;margin:14px 0">
                        @if($attorney->email)<li><strong>E-posta:</strong> {{ $attorney->email }}</li>@endif
                        @if($attorney->phone)<li><strong>Telefon:</strong> {{ $attorney->phone }}</li>@endif
                        @if($attorney->practiceAreas->count())<li><strong>Çalışma Alanları:</strong> {{ $attorney->practiceAreas->pluck('title')->join(', ') }}</li>@endif
                    </ul>
                    <div class="bio">{!! $attorney->bio !!}</div>

                    @if($attorney->education)
                        <h3 style="margin-top:30px">Eğitim Bilgileri</h3>
                        <ul>@foreach($attorney->education as $e)<li>{{ $e }}</li>@endforeach</ul>
                    @endif
                    @if($attorney->experience)
                        <h3 style="margin-top:20px">Mesleki Geçmiş</h3>
                        <ul>@foreach($attorney->experience as $e)<li>{{ $e }}</li>@endforeach</ul>
                    @endif

                    <a href="{{ route('consultation') }}" class="theme-btn" style="margin-top:20px">Ön Görüşme Talebi</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

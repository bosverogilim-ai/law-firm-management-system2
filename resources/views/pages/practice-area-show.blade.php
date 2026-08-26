@extends('layouts.app')
@section('title', $area->seo_title ?: $area->title)
@section('meta_description', $area->seo_description ?: $area->excerpt)

@section('content')
@include('partials.page-title', [
    'title' => $area->title,
    'subtitle' => $area->excerpt,
    'bgImage' => $area->banner_image ? media_url($area->banner_image) : null,
])

<div class="service-single-section section-padding">
    <div class="container">
        <div class="row">
            <div class="col col-lg-4 col-12">
                <div class="service-sidebar">
                    <div class="widget service-list-widget">
                        <h3>Practice Areas</h3>
                        <ul>
                            @foreach($others as $o)
                                <li><a href="{{ route('practice-areas.show', $o->slug) }}">{{ $o->title }} <i class="ti-angle-right"></i></a></li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="widget contact-widget"@if($area->cta_image) style="background-image: url('{{ media_url($area->cta_image) }}');"@endif>
                        <div>
                            <h3>Need Legal Help?</h3>
                            <p>Speak with our {{ $area->title }} team today.</p>
                            <a href="{{ route('consultation') }}" class="theme-btn">Free Consultation</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col col-lg-8 col-12">
                <div class="service-single-content">
                    @if($area->image)
                        <div class="img-holder"><img src="{{ media_url($area->image) }}" alt="{{ $area->title }}"></div>
                    @endif
                    <h2>{{ $area->title }}</h2>
                    <div class="content">{!! $area->body !!}</div>

                    @if($attorneys->count())
                        <h3 style="margin-top:40px">Attorneys in this Practice</h3>
                        <div class="row">
                            @foreach($attorneys as $att)
                                <div class="col col-md-6">
                                    <div class="team-card" style="display:flex;gap:15px;align-items:center;margin-bottom:20px">
                                        <img src="{{ media_url($att->photo, 'assets/images/team/img-1.jpg') }}" alt="{{ $att->name }}" style="width:80px;height:80px;border-radius:8px;object-fit:cover">
                                        <div>
                                            <h4 style="margin:0"><a href="{{ route('attorneys.show', $att->slug) }}">{{ $att->name }}</a></h4>
                                            <span>{{ $att->title }}</span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')
@section('title', 'Career Opportunities')

@php
    $sections = $sections ?? collect();
    $sec = fn ($k) => $sections->get($k);
    $vis = fn ($k) => ! $sections->has($k) || optional($sections->get($k))->is_active;
@endphp

@section('content')

@include('partials.page-banner', ['pageKey' => 'careers', 'defaultTitle' => 'Careers', 'defaultSubtitle' => 'Build your legal career with Valour Chambers.'])

@php
    $si = $sec('intro');
    $hasIntro = optional($si)->subtitle || optional($si)->body ||
        (optional($si)->title && optional($si)->title !== 'Section Intro');
@endphp
@if($vis('intro') && $hasIntro)
<div class="section-padding" style="padding-bottom:0">
    <div class="container">
        <div class="row">
            <div class="col col-lg-8 col-lg-offset-2 col-md-10 col-md-offset-1 text-center">
                <div class="section-title-s3">
                    @if(optional($si)->subtitle)<span>{{ $si->subtitle }}</span>@endif
                    @if(optional($si)->title)<h2>{{ $si->title }}</h2>@endif
                    @if(optional($si)->body)<p>{{ $si->body }}</p>@endif
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<div class="section-padding">
    <div class="container">
        <div class="row">
            <div class="col col-xs-12">
                @forelse($careers as $career)
                    <div class="career-item" style="border:1px solid #eee;border-radius:8px;padding:24px;margin-bottom:18px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:14px">
                        <div>
                            <h3 style="margin:0 0 6px"><a href="{{ route('careers.show', $career->slug) }}">{{ $career->title }}</a></h3>
                            <p style="margin:0;color:#888">
                                <i class="ti-location-pin"></i> {{ $career->location }} &nbsp;
                                <i class="ti-briefcase"></i> {{ $career->type }} &nbsp;
                                @if($career->closing_date)<i class="ti-time"></i> Closes {{ $career->closing_date->format('M d, Y') }}@endif
                            </p>
                        </div>
                        <a href="{{ route('careers.show', $career->slug) }}" class="theme-btn">View &amp; Apply</a>
                    </div>
                @empty
                    <p>There are no open positions at this time. Please check back soon.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

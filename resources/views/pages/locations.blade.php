@extends('layouts.app')
@section('title', 'Our Offices')

@php
    $sections = $sections ?? collect();
    $sec = fn ($k) => $sections->get($k);
    $vis = fn ($k) => ! $sections->has($k) || optional($sections->get($k))->is_active;
@endphp

@section('content')

@include('partials.page-banner', ['pageKey' => 'locations', 'defaultTitle' => 'Office Locations', 'defaultSubtitle' => 'Visit us at any of our offices.'])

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
            @forelse($locations as $loc)
                <div class="col col-lg-4 col-md-6 col-12">
                    <div style="border:1px solid #eee;border-radius:8px;padding:26px;margin-bottom:24px">
                        <h3 style="margin-top:0">{{ $loc->name }}</h3>
                        <ul style="list-style:none;padding:0;line-height:2">
                            <li><i class="ti-location-pin" style="color:#019ba5"></i> {{ $loc->address }}{{ $loc->city ? ', '.$loc->city : '' }}</li>
                            @if($loc->phone)<li><i class="ti-mobile" style="color:#019ba5"></i> {{ $loc->phone }}</li>@endif
                            @if($loc->email)<li><i class="ti-email" style="color:#019ba5"></i> {{ $loc->email }}</li>@endif
                            @if($loc->hours)<li><i class="ti-time" style="color:#019ba5"></i> {{ $loc->hours }}</li>@endif
                        </ul>
                    </div>
                </div>
            @empty
                <div class="col col-xs-12"><p>No office locations listed.</p></div>
            @endforelse
        </div>
    </div>
</div>
@endsection

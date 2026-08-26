@extends('layouts.app')
@section('title', 'Downloads & Resources')

@php
    $sections = $sections ?? collect();
    $sec = fn ($k) => $sections->get($k);
    $vis = fn ($k) => ! $sections->has($k) || optional($sections->get($k))->is_active;
@endphp

@section('content')

@include('partials.page-banner', ['pageKey' => 'resources', 'defaultTitle' => 'Downloads & Resources', 'defaultSubtitle' => 'Helpful legal templates, guides and forms.'])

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
        @forelse($resources as $category => $items)
            <h3 style="text-transform:capitalize;margin-bottom:20px;border-bottom:2px solid #f0f0f0;padding-bottom:10px">{{ $category ?: 'General' }}</h3>
            <div class="row" style="display:flex;flex-wrap:wrap;margin-bottom:30px">
                @foreach($items as $res)
                    <div class="col col-lg-4 col-md-6 col-xs-12" style="display:flex;margin-bottom:24px">
                        <div style="border:1px solid #eee;border-radius:8px;padding:26px;width:100%;display:flex;flex-direction:column">
                            <div style="margin-bottom:14px">
                                <i class="ti-file" style="font-size:34px;color:#019ba5"></i>
                            </div>
                            <span style="font-size:11px;font-weight:700;letter-spacing:1px;color:#019ba5;text-transform:uppercase;margin-bottom:8px">{{ strtoupper($res->file_type ?? 'PDF') }}</span>
                            <h4 style="margin:0 0 8px;font-size:16px;line-height:1.4">{{ $res->title }}</h4>
                            <p style="color:#888;font-size:14px;flex:1;margin-bottom:16px">{{ $res->description }}</p>
                            <div style="display:flex;align-items:center;justify-content:space-between;margin-top:auto">
                                <span style="font-size:12px;color:#bbb"><i class="ti-download"></i> {{ $res->downloads ?? 0 }} downloads</span>
                                <a href="{{ $res->file_path ? media_url($res->file_path) : '#' }}" class="theme-btn" style="padding:8px 20px;font-size:13px">Download</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @empty
            <p>No resources available yet.</p>
        @endforelse
    </div>
</div>
@endsection

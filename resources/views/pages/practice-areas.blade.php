@extends('layouts.app')

@section('title', 'Practice Areas')

@php
    $sections = $sections ?? collect();
    $sec = fn ($k) => $sections->get($k);
    $vis = fn ($k) => ! $sections->has($k) || optional($sections->get($k))->is_active;
@endphp

@section('content')
<!-- end of header -->

        @include('partials.page-banner', ['pageKey' => 'practice-areas', 'defaultTitle' => 'Practice Areas', 'defaultSubtitle' => 'Comprehensive legal services'])

        <!-- start service-section -->
        <section class="service-section section-padding">
            <div class="content-area clearfix">
                @php $si = $sec('intro'); @endphp
                <div class="left-col">
                    <div class="inner-content">
                        <blockquote>{{ optional($si)->extra('quote') ?: '" We are committed to providing our clients with the highest level of legal counsel, advocacy and service."' }}</blockquote>
                        <h4>{{ optional($si)->extra('quote_author') ?: 'Managing Partner' }}</h4>
                        <span>{{ optional($si)->extra('quote_role') ?: 'Valour Chambers' }}</span>
                    </div>
                </div>
                <div class="right-col">
                    <div class="section-title-s2">
                        <div class="icon"><i class="fi flaticon-balance"></i></div>
                        <span>{{ optional($si)->subtitle ?: 'What we are expert at' }}</span>
                        <h2>{{ optional($si)->title ?: 'Legal Practice Areas' }}</h2>
                        @if(optional($si)->body)<p>{{ $si->body }}</p>@endif
                    </div>
                    <div class="service-grids row-strip clearfix">
                        @forelse(($practiceAreas ?? collect()) as $area)
                        <div class="grid">
                            <i class="fi {{ $area->icon ?: 'flaticon-balance' }}"></i>
                            <h3><a href="{{ route('practice-areas.show', $area->slug) }}">{{ $area->title }}</a></h3>
                            <p>{{ \Illuminate\Support\Str::limit(strip_tags($area->excerpt), 70) }}</p>
                        </div>
                        @empty
                        <p>Our practice areas will be listed here soon.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </section>
        <!-- end service-section -->
@endsection

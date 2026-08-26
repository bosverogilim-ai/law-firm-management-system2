@extends('layouts.app')

@section('title', 'Our Attorneys')

@php
    $sections = $sections ?? collect();
    $sec = fn ($k) => $sections->get($k);
    $vis = fn ($k) => ! $sections->has($k) || optional($sections->get($k))->is_active;
@endphp

@section('content')
<!-- end of header -->

        @include('partials.page-banner', ['pageKey' => 'attorneys', 'defaultTitle' => 'Our Attorneys', 'defaultSubtitle' => 'Meet our experienced legal team'])

        <!-- start team-section -->
        <section class="team-section section-padding">
            <div class="container">
                @if($vis('intro'))
                @php $si = $sec('intro'); @endphp
                <div class="row">
                    <div class="col col-lg-6 col-lg-offset-3 col-md-8 col-md-offset-2 col-sm-10 col-sm-offset-1">
                        <div class="section-title-s3">
                            <div class="icon"><i class="fi flaticon-suitcase"></i></div>
                            <span>{{ optional($si)->subtitle ?: 'Qualified Attorneys' }}</span>
                            <h2>{{ optional($si)->title ?: 'Meet Our Experts' }}</h2>
                            @if(optional($si)->body)<p>{{ $si->body }}</p>@endif
                        </div>
                    </div>
                </div>
                @endif
                <div class="row">
                    <div class="col col-xs-12">
                        <div class="team-grids team-slider">
                            @foreach(($attorneys ?? collect()) as $member)
                            <div class="grid">
                                <div class="img-holder">
                                    <img src="{{ media_url($member->photo, 'assets/images/team/img-1.jpg') }}" alt="{{ $member->name }}">
                                </div>
                                <div class="details">
                                    <div class="social">
                                        <ul>
                                            @if($member->facebook)<li><a href="{{ $member->facebook }}" target="_blank" rel="noopener"><i class="ti-facebook"></i></a></li>@endif
                                            @if($member->twitter)<li><a href="{{ $member->twitter }}" target="_blank" rel="noopener"><i class="ti-twitter-alt"></i></a></li>@endif
                                            @if($member->linkedin)<li><a href="{{ $member->linkedin }}" target="_blank" rel="noopener"><i class="ti-linkedin"></i></a></li>@endif
                                            @if($member->instagram)<li><a href="{{ $member->instagram }}" target="_blank" rel="noopener"><i class="ti-instagram"></i></a></li>@endif
                                        </ul>
                                    </div>
                                    <h3><a href="{{ route('attorneys.show', $member->slug) }}">{{ $member->name }}</a></h3>
                                    <p>{{ $member->title }}</p>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div> <!-- end container -->
        </section>
        <!-- end team-section -->
@endsection

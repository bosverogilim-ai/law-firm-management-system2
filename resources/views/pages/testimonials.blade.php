@extends('layouts.app')

@section('title', 'Testimonials')

@php
    $sections = $sections ?? collect();
    $sec = fn ($k) => $sections->get($k);
    $vis = fn ($k) => ! $sections->has($k) || optional($sections->get($k))->is_active;
@endphp

@section('content')
<!-- end of header -->

        @include('partials.page-banner', ['pageKey' => 'testimonials', 'defaultTitle' => 'Testimonials', 'defaultSubtitle' => 'What our clients say'])

        <!-- start testimonials-section -->
        <section class="testimonials-section section-padding">
            <div class="container">
                <div class="row">
                    <div class="col col-lg-5">
                        @php $si = $sec('intro'); @endphp
                        <div class="section-title-s4">
                            <div class="icon"><i class="fi flaticon-blocks-with-angled-cuts"></i></div>
                            <span>{{ optional($si)->subtitle ?: 'Testimonials' }}</span>
                            <h2>{{ optional($si)->title ?: 'What our Clients say About us' }}</h2>
                            @if(optional($si)->body)<p>{{ $si->body }}</p>@endif
                        </div>
                    </div>
                    <div class="col col-lg-7">
                        <div class="testimonials-grids testimonials-slider">
                            @foreach(($testimonials ?? collect()) as $testimonial)
                            <div class="grid">
                                <i class="fi flaticon-left-quote"></i>
                                <p>{{ $testimonial->content }}</p>
                                <div class="client-info">
                                    <div class="img-holder">
                                        <img src="{{ media_url($testimonial->photo, 'assets/images/testimonials/img-1.jpg') }}" alt="{{ $testimonial->client_name }}">
                                    </div>
                                    <h3>{{ $testimonial->client_name }}</h3>
                                    <span>{{ $testimonial->client_title }}</span>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div> <!-- end container -->
        </section>
        <!-- end testimonials-section -->
@endsection

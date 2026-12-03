@extends('layouts.app')

@section('title', 'Emsal Kararlar')

@php
    $sections = $sections ?? collect();
    $sec = fn ($k) => $sections->get($k);
    $vis = fn ($k) => ! $sections->has($k) || optional($sections->get($k))->is_active;
@endphp

@section('content')
<!-- end of header -->

        @include('partials.page-banner', ['pageKey' => 'case-studies', 'defaultTitle' => 'Emsal Kararlar', 'defaultSubtitle' => 'Hukuki karar ve inceleme örnekleri'])

        <!-- start case-studies-section -->
        <section class="case-studies-section case-studies-pg-section section-padding">
            <div class="container">
                @php $si = $sec('intro'); @endphp
                <div class="row">
                    <div class="col col-lg-6 col-lg-offset-3 col-md-8 col-md-offset-2 col-sm-10 col-sm-offset-1">
                        <div class="section-title-s3">
                            <div class="icon"><i class="fi flaticon-suitcase"></i></div>
                            <span>{{ optional($si)->subtitle ?: 'Hukuki İncelemelerimiz' }}</span>
                            <h2>{{ optional($si)->title ?: 'Güncel Emsal Kararlar' }}</h2>
                            @if(optional($si)->body)<p>{{ $si->body }}</p>@endif
                        </div>
                    </div>
                </div>
            </div>
            <div class="content-area">
                <div class="case-studies-grids case-studies-slider">
                    @forelse(($caseStudies ?? collect()) as $case)
                    <div class="grid">
                        <div class="img-holder">
                            <img src="{{ media_url($case->image, 'assets/images/case-studies/img-1.jpg') }}" alt="{{ $case->title }}">
                        </div>
                        <div class="overlay">
                            <div class="content">
                                <p class="cat">{{ $case->practiceArea?->title ?? 'Hukuk Alanı' }}</p>
                                <h3><a href="{{ route('case-studies.show', $case->slug) }}">{{ $case->title }}</a></h3>
                            </div>
                        </div>
                    </div>
                    @empty
                    <p style="padding:40px 20px">Henüz yayınlanmış bir emsal karar bulunmamaktadır.</p>
                    @endforelse
                </div>
            </div>
            @if($caseStudies instanceof \Illuminate\Pagination\LengthAwarePaginator && $caseStudies->hasPages())
            <div class="container" style="padding-top:30px">
                {{ $caseStudies->links() }}
            </div>
            @endif
        </section>
        <!-- end case-studies-section -->
@endsection

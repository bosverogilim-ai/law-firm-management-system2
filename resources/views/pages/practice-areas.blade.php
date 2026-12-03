@extends('layouts.app')

@section('title', 'Çalışma Alanlarımız')

@php
    $sections = $sections ?? collect();
    $sec = fn ($k) => $sections->get($k);
    $vis = fn ($k) => ! $sections->has($k) || optional($sections->get($k))->is_active;
@endphp

@section('content')
<!-- end of header -->

        @include('partials.page-banner', ['pageKey' => 'practice-areas', 'defaultTitle' => 'Çalışma Alanlarımız', 'defaultSubtitle' => 'Kapsamlı hukuki danışmanlık ve avukatlık hizmetleri'])

        <!-- start service-section -->
        <section class="service-section section-padding">
            <div class="content-area clearfix">
                @php $si = $sec('intro'); @endphp
                <div class="left-col">
                    <div class="inner-content">
                        <blockquote>{{ optional($si)->extra('quote') ?: '" Müvekkillerimize hukukun üstünlüğü ve meslek etiği çerçevesinde en özenli hukuki danışmanlık ve temsil hizmetini sunmayı ilke ediniyoruz."' }}</blockquote>
                        <h4>{{ optional($si)->extra('quote_author') ?: 'Kurucu Avukat' }}</h4>
                        <span>{{ optional($si)->extra('quote_role') ?: 'Atmaca Hukuk Bürosu' }}</span>
                    </div>
                </div>
                <div class="right-col">
                    <div class="section-title-s2">
                        <div class="icon"><i class="fi flaticon-balance"></i></div>
                        <span>{{ optional($si)->subtitle ?: 'Hizmet Verdiğimiz Alanlar' }}</span>
                        <h2>{{ optional($si)->title ?: 'Hukuki Çalışma Alanlarımız' }}</h2>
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
                        <p>Çalışma alanlarımız yakında burada listelenecektir.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </section>
        <!-- end service-section -->
@endsection

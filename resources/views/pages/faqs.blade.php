@extends('layouts.app')

@section('title', 'Sıkça Sorulan Sorular')

@php
    $sections = $sections ?? collect();
    $sec = fn ($k) => $sections->get($k);
    $vis = fn ($k) => ! $sections->has($k) || optional($sections->get($k))->is_active;
@endphp

@section('content')
<!-- end of header -->

        @include('partials.page-banner', ['pageKey' => 'faqs', 'defaultTitle' => 'Sıkça Sorulan Sorular', 'defaultSubtitle' => 'Hukuki süreçler hakkında en sık merak edilen soruların yanıtları'])

        <!-- start faq-pg-section -->
        <section class="faq-pg-section section-padding">
            <div class="container">
                @php $si = $sec('intro'); @endphp
                <div class="row">
                    <div class="col col-lg-6 col-lg-offset-3 col-md-8 col-md-offset-2 col-sm-10 col-sm-offset-1">
                        <div class="section-title-s3">
                            <div class="icon"><i class="fi flaticon-suitcase"></i></div>
                            <span>{{ optional($si)->subtitle ?: 'S.S.S.' }}</span>
                            <h2>{{ optional($si)->title ?: 'Sıkça Sorulan Sorular' }}</h2>
                            @if(optional($si)->body)<p>{{ $si->body }}</p>@endif
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col col-xs-12">
                        <div class="panel-group faq-accordion theme-accordion-s1" id="accordion">
                            @php($i = 0)
                            @forelse(($faqs ?? collect()) as $category => $items)
                                @foreach($items as $faq)
                                    @php($i++)
                                    <div class="panel panel-default">
                                        <div class="panel-heading">
                                            <a class="{{ $i === 1 ? '' : 'collapsed' }}" data-toggle="collapse" data-parent="#accordion" href="#collapse-{{ $i }}" aria-expanded="{{ $i === 1 ? 'true' : 'false' }}">{{ $faq->question }}</a>
                                        </div>
                                        <div id="collapse-{{ $i }}" class="panel-collapse collapse {{ $i === 1 ? 'in' : '' }}">
                                            <div class="panel-body">
                                                <div>{!! $faq->answer !!}</div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @empty
                                <p>Sıkça sorulan sorular yakında burada yayınlanacaktır.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div> <!-- end container -->
        </section>
        <!-- end faq-pg-section -->
@endsection

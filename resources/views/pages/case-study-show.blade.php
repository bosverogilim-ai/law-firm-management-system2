@extends('layouts.app')
@section('title', $caseStudy->title)

@section('content')
@include('partials.page-title', [
    'title' => $caseStudy->title,
    'subtitle' => $caseStudy->result,
    'bgImage' => $caseStudy->banner_image ? media_url($caseStudy->banner_image) : null,
])

<div class="project-single-section section-padding">
    <div class="container">
        <div class="row">
            <div class="col col-xs-12">
                @if($caseStudy->image)
                    <div class="img-holder">
                        <img src="{{ media_url($caseStudy->image) }}"
                             alt="{{ $caseStudy->title }}"
                             style="width:100%;height:auto;max-height:420px;object-fit:cover;border-radius:8px;display:block">
                    </div>
                @endif
                <div class="project-content" style="margin-top:24px">
                    <ul class="project-meta" style="list-style:none;display:flex;flex-wrap:wrap;gap:30px;padding:0;border-bottom:1px solid #eee;padding-bottom:18px;margin-bottom:24px">
                        <li><small>Çalışma Alanı</small><br><strong>{{ $caseStudy->practiceArea?->title ?? 'Genel' }}</strong></li>
                        <li><small>Taraf / Müvekkil</small><br><strong>{{ $caseStudy->client_name ?? 'Gizli Tutulmaktadır' }}</strong></li>
                        <li><small>Karar Özeti / Sonuç</small><br><strong>{{ $caseStudy->result }}</strong></li>
                        <li><small>Karar Tarihi</small><br><strong>{{ optional($caseStudy->case_date)->format('m.Y') }}</strong></li>
                    </ul>
                    <h2>{{ $caseStudy->title }}</h2>
                    <div class="content">{!! $caseStudy->body !!}</div>
                </div>

                @if($related->count())
                    <h3 style="margin-top:40px">Benzer Emsal Kararlar</h3>
                    <div class="row">
                        @foreach($related as $rc)
                            <div class="col col-md-4">
                                <div class="case-card" style="border:1px solid #eee;border-radius:8px;overflow:hidden;margin-bottom:20px">
                                    <img src="{{ media_url($rc->image, 'assets/images/case-studies/img-1.jpg') }}" alt="" style="width:100%;height:160px;object-fit:cover">
                                    <div style="padding:14px"><a href="{{ route('case-studies.show', $rc->slug) }}"><strong>{{ $rc->title }}</strong></a></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

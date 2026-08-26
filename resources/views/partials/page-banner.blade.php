@php
    $banner = \App\Models\PageSection::where('page_key', $pageKey)->where('section_key', 'banner')->first();
    $bTitle = $banner && $banner->title ? $banner->title : ($defaultTitle ?? 'Page');
    $bSub   = $banner && $banner->subtitle ? $banner->subtitle : ($defaultSubtitle ?? null);
    $bImg   = $banner && $banner->image ? media_url($banner->image) : null;
@endphp
<!-- start page-title -->
<section class="page-title"@if($bImg) style="background-image: url('{{ $bImg }}');"@endif>
    <div class="container">
        <div class="row">
            <div class="col col-xs-12">
                <h2>{{ $bTitle }}</h2>
                @if($bSub)<p>{{ $bSub }}</p>@endif
            </div>
        </div> <!-- end row -->
    </div> <!-- end container -->
</section>
<!-- end page-title -->

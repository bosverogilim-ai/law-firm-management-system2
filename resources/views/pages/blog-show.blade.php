@extends('layouts.app')
@section('title', $post->seo_title ?: $post->title)
@section('meta_description', $post->seo_description ?: $post->excerpt)

@section('content')
@include('partials.page-title', ['title' => 'Hukuki Makaleler'])

<div class="blog-single-section section-padding">
    <div class="container">
        <div class="row">
            <div class="col col-lg-8 col-12">
                <div class="blog-content">
                    <div class="post">
                        @if($post->featured_image)
                            <div class="entry-media"><img src="{{ media_url($post->featured_image) }}" alt="{{ $post->title }}" style="width:100%;border-radius:8px"></div>
                        @endif
                        <ul class="entry-meta" style="list-style:none;display:flex;gap:20px;padding:14px 0;color:#888">
                            <li><i class="ti-user"></i> {{ $post->author?->name ?? 'Atmaca Hukuk Bürosu' }}</li>
                            <li><i class="ti-folder"></i> {{ $post->category?->name }}</li>
                            <li><i class="ti-calendar"></i> {{ optional($post->published_at)->format('d.m.Y') }}</li>
                            <li><i class="ti-eye"></i> {{ $post->views }} görüntülenme</li>
                        </ul>
                        <h2>{{ $post->title }}</h2>
                        <div class="content">{!! $post->body !!}</div>
                        @if($post->tags)
                            <div class="tag-share" style="margin-top:24px">
                                @foreach($post->tags as $tag)<span class="badge" style="background:#f1f1f1;padding:5px 12px;border-radius:20px;margin-right:6px">#{{ $tag }}</span>@endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            <div class="col col-lg-4 col-12">
                <div class="blog-sidebar">
                    <div class="widget category-widget">
                        <h3>Kategoriler</h3>
                        <ul>
                            @foreach($categories as $cat)
                                <li><a href="{{ route('blog.index', ['category'=>$cat->slug]) }}">{{ $cat->name }} ({{ $cat->posts_count }})</a></li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="widget recent-post-widget">
                        <h3>Son Yazılar</h3>
                        <div class="posts">
                            @foreach($recent as $rp)
                                <div class="post" style="display:flex;gap:12px;margin-bottom:14px">
                                    <img src="{{ media_url($rp->featured_image, 'assets/images/recent-posts/img-1.jpg') }}" alt="" style="width:64px;height:64px;border-radius:6px;object-fit:cover">
                                    <div><a href="{{ route('blog.show', $rp->slug) }}">{{ Str::limit($rp->title, 45) }}</a></div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

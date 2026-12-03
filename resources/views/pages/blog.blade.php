@extends('layouts.app')

@section('title', 'Hukuki Makaleler')

@section('content')
<!-- end of header -->


        @include('partials.page-banner', ['pageKey' => 'blog', 'defaultTitle' => 'Hukuki Makaleler', 'defaultSubtitle' => 'Güncel mevzuat değerlendirmeleri ve hukuki bilgilendirmeler'])


        <!-- start blog-pg-section -->
        <section class="blog-pg-section section-padding">
            <div class="container">
                <div class="row">
                    <div class="col col-md-8">
                        <div class="blog-content">
                            @forelse(($posts ?? collect()) as $post)
                            <div class="post format-standard-image">
                                @if($post->featured_image)
                                <div class="entry-media">
                                    <img src="{{ media_url($post->featured_image) }}" alt="{{ $post->title }}">
                                </div>
                                @endif
                                <div class="entry-details">
                                    <div class="cat">{{ $post->category?->name ?? 'Hukuki Makaleler' }}</div>
                                    <h3><a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a></h3>
                                    <p>{{ \Illuminate\Support\Str::limit(strip_tags($post->excerpt ?: $post->body), 220) }}</p>
                                    <a href="{{ route('blog.show', $post->slug) }}" class="read-more">Devamını Oku</a>
                                </div>
                                <div class="entry-meta">
                                    <span>Yazar: <a href="#">{{ $post->author?->name ?? 'Atmaca Hukuk Bürosu' }}</a> </span>
                                    <span>Tarih: {{ optional($post->published_at)->format('d.m.Y') }} </span>
                                </div>
                            </div>
                            @empty
                                <p>Henüz yayınlanmış bir makale bulunmamaktadır.</p>
                            @endforelse
                            <div class="pagination-wrapper pagination-wrapper-left">
                                {{ $posts->onEachSide(1)->links() }}
                            </div>
                        </div>
                    </div>
                    <div class="col col-md-4">
                        <div class="blog-sidebar">
                            <div class="widget search-widget">
                                <h3>Arama</h3>
                                <form action="{{ route('blog.index') }}" method="get">
                                    <div>
                                        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Makale ara...">
                                        <button type="submit"><i class="ti-search"></i></button>
                                    </div>
                                </form>
                            </div>
                            <div class="widget category-widget">
                                <h3>Kategoriler</h3>
                                <ul>
                                    @foreach(($categories ?? collect()) as $cat)
                                    <li><a href="{{ route('blog.index', ['category' => $cat->slug]) }}">{{ $cat->name }} <span>({{ $cat->posts_count }})</span></a></li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="widget recent-post-widget">
                                <h3>Son Yazılar</h3>
                                <div class="posts">
                                    @foreach(($recent ?? collect()) as $rp)
                                    <div class="post">
                                        <div class="img-holder">
                                            <img src="{{ media_url($rp->featured_image, 'assets/images/recent-posts/img-1.jpg') }}" alt="{{ $rp->title }}">
                                        </div>
                                        <div class="details">
                                            <h4><a href="{{ route('blog.show', $rp->slug) }}">{{ \Illuminate\Support\Str::limit($rp->title, 45) }}</a></h4>
                                            <span class="date"><i class="ti-timer"></i>{{ optional($rp->published_at)->format('d.m.Y') }}</span>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                            <div class="widget tag-widget">
                                <h3>Etiketler</h3>
                                <ul>
                                    <li><a href="#">Çalışma Alanları</a></li>
                                    <li><a href="#">Ceza Hukuku</a></li>
                                    <li><a href="#">Hukuki Danışmanlık</a></li>
                                    <li><a href="#">Aile Hukuku</a></li>
                                    <li><a href="#">Gayrimenkul Hukuku</a></li>
                                    <li><a href="#">Ticaret ve Finans Hukuku</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div> <!-- end container -->
        </section>
        <!-- end blog-pg-section -->
@endsection

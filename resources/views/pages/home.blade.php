@extends('layouts.app')

@section('title', 'Ana Sayfa')

@php
    $home = $home ?? collect();
    $sec  = fn ($k) => $home->get($k);
    $vis  = fn ($k) => ! $home->has($k) || optional($home->get($k))->is_active;
@endphp

@section('content')
<!-- end of header -->

        @if($vis('hero'))
        @php($s = $sec('hero'))
        <!-- start of hero -->
        <section class="hero-slider hero-style-1">
            <div class="swiper-container">
                <div class="swiper-wrapper">
                    @foreach(optional($s)->extra('slides', []) ?? [] as $slide)
                    <div class="swiper-slide">
                        <div class="slide-inner slide-bg-image" data-background="{{ media_url($slide['image'] ?? 'assets/images/slider/slide-1.jpg') }}" data-text="<h4>{{ $slide['tag'] ?? '' }}</h4>">
                            <div class="container">
                                <div data-swiper-parallax="300" class="slide-title">
                                    <h2>{{ $slide['title'] ?? '' }}</h2>
                                </div>
                                <div data-swiper-parallax="400" class="slide-text">
                                    <p>{{ $slide['text'] ?? '' }}</p>
                                </div>
                                <div class="clearfix"></div>
                                <div data-swiper-parallax="500" class="slide-btns">
                                    <a href="{{ $slide['button_link'] ?? '#' }}" class="theme-btn">{{ $slide['button_text'] ?? 'Detaylı Bilgi' }}</a>
                                </div>
                            </div>
                        </div> <!-- end slide-inner -->
                    </div> <!-- end swiper-slide -->
                    @endforeach
                </div>
                <!-- end swiper-wrapper -->
                <div class="swiper-cust-pagination"></div>
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
            </div>
        </section>
        <!-- end of hero slider -->
        @endif


        @if($vis('about'))
        @php($s = $sec('about'))
        <!-- start about-section -->
        <section class="about-section section-padding">
            <div class="container">
                <div class="row">
                    <div class="col col-md-4">
                        <div class="left-col">
                            <div class="section-title">
                                <span>{{ optional($s)->subtitle }}</span>
                                <h2>{{ optional($s)->title }}</h2>
                                <p>{{ optional($s)->body }}</p>
                                <a href="{{ optional($s)->button_link ?: '/about' }}" class="more-about">{{ optional($s)->button_text ?: 'Hakkımızda Daha Fazla Bilgi' }} <i class="fi flaticon-next-1"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col col-md-4">
                        <div class="mid-col">
                            <img src="{{ media_url(optional($s)->image, 'assets/images/about.jpg') }}" alt>
                        </div>
                    </div>
                    <div class="col col-md-4">
                        <div class="right-col">
                            <p>{{ optional($s)->extra('right_text') }}</p>
                            <div class="quoter">
                                <h4>{{ optional($s)->extra('quoter_name') }}</h4>
                                <span>{{ optional($s)->extra('quoter_role') }}</span>
                            </div>
                            <div class="signature">
                                <img src="{{ media_url(optional($s)->extra('signature'), 'assets/images/signature.png') }}" alt>
                            </div>
                        </div>
                    </div>
                </div>
            </div> <!-- end container -->
        </section>
        <!-- end about-section -->
        @endif


        @if($vis('features'))
        @php($s = $sec('features'))
        <!-- start feature-section -->
        <section class="feature-section section-padding">
            <div class="container">
                <div class="row">
                    <div class="col col-lg-3 col-sm-6">
                        <div class="info-col"@if(optional($s)->image) style="background-image: url('{{ media_url(optional($s)->image) }}');"@endif>
                            <h4>{{ optional($s)->title }}</h4>
                            <a href="{{ optional($s)->button_link ?: '/contact' }}" class="theme-btn-s2">{{ optional($s)->button_text ?: 'Bizimle İletişime Geçin' }}</a>
                        </div>
                    </div>
                    @foreach(optional($s)->extra('items', []) ?? [] as $item)
                    <div class="col col-lg-3 col-sm-6">
                        <div class="feature-grid">
                            <i class="fi {{ $item['icon'] ?? 'flaticon-balance' }}"></i>
                            <h3>{{ $item['title'] ?? '' }}</h3>
                            <p>{{ $item['text'] ?? '' }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div> <!-- end container -->
        </section>
        <!-- end feature-section -->
        @endif


        @if($vis('services'))
        @php($s = $sec('services'))
        <!-- start service-section -->
        <section class="service-section">
            <div class="content-area clearfix">
                <div class="left-col"@if(optional($s)->image) style="background-image: url('{{ media_url(optional($s)->image) }}');"@endif>
                    <div class="inner-content">
                        <blockquote>“ {{ optional($s)->extra('quote') }}”</blockquote>
                        <h4>{{ optional($s)->extra('quote_author') }}</h4>
                        <span>{{ optional($s)->extra('quote_role') }}</span>
                    </div>
                </div>
                <div class="right-col">
                    <div class="section-title-s2">
                        <span>{{ optional($s)->subtitle }}</span>
                        <h2>{{ optional($s)->title }}</h2>
                        <p>{{ optional($s)->body }}</p>
                    </div>
                    <div class="service-grids clearfix">
                        @foreach(($practiceAreas ?? collect()) as $area)
                        <div class="grid">
                            <i class="fi {{ $area->icon ?: 'flaticon-balance' }}"></i>
                            <h3><a href="{{ route('practice-areas.show', $area->slug) }}">{{ $area->title }}</a></h3>
                            <p>{{ \Illuminate\Support\Str::limit(strip_tags($area->excerpt), 50) }}</p>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
        <!-- end service-section -->
        @endif


        @if($vis('case_studies'))
        @php($s = $sec('case_studies'))
        <!-- start case-studies-section -->
        <section class="case-studies-section section-padding">
            <div class="container">
                <div class="row">
                    <div class="col col-lg-6 col-lg-offset-3 col-md-8 col-md-offset-2 col-sm-10 col-sm-offset-1">
                        <div class="section-title-s3">
                            <span>{{ optional($s)->subtitle }}</span>
                            <h2>{{ optional($s)->title }}</h2>
                            <p>{{ optional($s)->body }}</p>
                        </div>
                    </div>
                </div>
            </div> <!-- end container -->
            <div class="content-area">
                <div class="case-studies-grids case-studies-slider">
                    @foreach(($caseStudies ?? collect()) as $cs)
                    <div class="grid">
                        <div class="img-holder">
                            <img src="{{ media_url($cs->image, 'assets/images/case-studies/img-1.jpg') }}" alt="{{ $cs->title }}">
                        </div>
                        <div class="overlay">
                            <div class="content">
                                <p class="cat">{{ $cs->practiceArea?->title ?? 'Emsal Karar' }}</p>
                                <h3><a href="{{ route('case-studies.show', $cs->slug) }}">{{ $cs->title }}</a></h3>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            <div class="container" style="margin-top:50px;text-align:center">
                <a href="{{ route('case-studies.index') }}" class="theme-btn">Tüm Emsal Kararları İncele</a>
            </div>
        </section>
        <!-- end case-studies-section -->
        @endif


        @if($vis('testimonials'))
        @php($s = $sec('testimonials'))
        <!-- start testimonials-section -->
        <section class="testimonials-section section-padding">
            <div class="container">
                <div class="row">
                    <div class="col col-lg-5">
                        <div class="section-title-s4">
                            <div class="icon">
                                <i class="fi flaticon-blocks-with-angled-cuts"></i>
                            </div>
                            <span>{{ optional($s)->subtitle }}</span>
                            <h2>{{ optional($s)->title }}</h2>
                            <p>{{ optional($s)->body }}</p>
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
        @endif


        @if($vis('cta'))
        @php($s = $sec('cta'))
        <!-- start cta-section -->
        <section class="cta-section"@if(optional($s)->extra('background_image')) style="background-image: url('{{ media_url(optional($s)->extra('background_image')) }}');"@endif>
            <div class="container">
                <div class="row">
                    <div class="col col-xs-12">
                        <div class="cta-conetnt">
                            <div class="cta-logo">
                                <img src="{{ media_url(optional($s)->image, 'assets/images/cta-logo.png') }}" alt>
                            </div>
                            <h5>{{ optional($s)->subtitle }}</h5>
                            <h2>{{ optional($s)->title }}</h2>
                            <a href="{{ optional($s)->button_link ?: '/consultation' }}" class="theme-btn-s3">{{ optional($s)->button_text ?: 'Ön Görüşme Talebi Oluştur' }}</a>
                        </div>
                    </div>
                </div>
            </div> <!-- end container -->
        </section>
        <!-- end cta-section -->
        @endif


        @if($vis('team'))
        @php($s = $sec('team'))
        <!-- start team-section -->
        <section class="team-section section-padding">
            <div class="container">
                <div class="row">
                    <div class="col col-lg-6 col-lg-offset-3 col-md-8 col-md-offset-2 col-sm-10 col-sm-offset-1">
                        <div class="section-title-s3">
                            <div class="icon">
                                <i class="fi flaticon-suitcase"></i>
                            </div>
                            <span>{{ optional($s)->subtitle }}</span>
                            <h2>{{ optional($s)->title }}</h2>
                            <p>{{ optional($s)->body }}</p>
                        </div>
                    </div>
                </div>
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
        @endif


        @if($vis('contact'))
        @php($s = $sec('contact'))
        <!-- start contact-section -->
        <section class="contact-section"@if(optional($s)->image) style="background-image: url('{{ media_url(optional($s)->image) }}');"@endif>
            <div class="content-area clearfix">
                <div class="contact-info-col">
                    <div class="contact-info">
                        <ul>
                            <li>
                                <i class="fi flaticon-home-3"></i>
                                <h4>Merkez Ofisimiz</h4>
                                <p>{{ \App\Models\SiteSetting::get('contact_address', 'Cevizli Mah. Kartal / İstanbul') }}</p>
                            </li>
                            <li>
                                <i class="fi flaticon-email"></i>
                                <h4>E-posta Adresimiz</h4>
                                <p>{{ \App\Models\SiteSetting::get('contact_email', 'info@atmacahukuk.com') }}</p>
                            </li>
                            <li>
                                <i class="fi flaticon-support"></i>
                                <h4>Telefon</h4>
                                <p>{{ \App\Models\SiteSetting::get('contact_phone', '+90 (216) 000 00 00') }}</p>
                            </li>
                            <li>
                                <i class="fi flaticon-clock"></i>
                                <h4>Çalışma Saatleri</h4>
                                <p>{{ \App\Models\SiteSetting::get('office_hours', 'Pzt-Cmt: 09:00 – 18:00') }}</p>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="contact-form-col">
                    <div class="section-title-s2">
                        <span>{{ optional($s)->subtitle }}</span>
                        <h2>{!! nl2br(e(optional($s)->title)) !!}</h2>
                        <p>{{ optional($s)->body }}</p>
                    </div>

                    <div class="contact-form">
                        @if(session('success'))<div class="alert alert-success" style="margin-bottom:15px">{{ session('success') }}</div>@endif
                        <form method="post" action="{{ route('contact.submit') }}" class="contact-validation-active" id="contact-form-main">
                            @csrf
                            <div>
                                <input type="text" class="form-control" name="name" placeholder="Adınız Soyadınız*" value="{{ old('name') }}" required>
                            </div>
                            <div>
                                <input type="email" class="form-control" name="email" placeholder="E-posta Adresiniz*" value="{{ old('email') }}" required>
                            </div>
                            <div>
                                <input type="text" class="form-control" name="phone" placeholder="Telefon Numaranız*" value="{{ old('phone') }}">
                            </div>
                            <div>
                                <input type="text" class="form-control" name="subject" placeholder="Konu" value="{{ old('subject') }}">
                            </div>
                            <div class="fullwidth">
                                <textarea class="form-control" name="message" placeholder="Hukuki Konu / Mesajınız..." required>{{ old('message') }}</textarea>
                            </div>
                            <div class="submit-area">
                                <button type="submit" class="theme-btn-s3">Mesajı Gönder</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div> <!-- end content-area -->
        </section>
        <!-- end contact-section -->
        @endif


        @if($vis('blog'))
        @php($s = $sec('blog'))
        <!-- start blog-section -->
        <section class="blog-section section-padding">
            <div class="container">
                <div class="row">
                    <div class="col col-lg-4">
                        <div class="section-title-s4">
                            <span>{{ optional($s)->subtitle }}</span>
                            <h2>{{ optional($s)->title }}</h2>
                            <p>{{ optional($s)->body }}</p>
                            <a href="{{ route('blog.index') }}" class="theme-btn">Tüm Yazıları Görüntüle</a>
                        </div>
                    </div>
                    <div class="col col-lg-8">
                        <div class="blog-grids clearfix">
                            @foreach(($posts ?? collect()) as $post)
                            <div class="grid">
                                <div class="entry-media">
                                    <img src="{{ media_url($post->featured_image, 'assets/images/blog/img-1.jpg') }}" alt="{{ $post->title }}">
                                </div>
                                <div class="entry-details">                                <div class="entry-details">
                                    <div class="cat">{{ $post->category?->name ?? 'Hukuki Makaleler' }}</div>
                                    <h3><a href="{{ route('blog.show', $post->slug) }}">{{ \Illuminate\Support\Str::limit($post->title, 55) }}</a></h3>
                                    <a href="{{ route('blog.show', $post->slug) }}" class="read-more">Devamını Oku</a>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div> <!-- end container -->
        </section>
        <!-- end blog-section -->
        @endif
@endsection

    

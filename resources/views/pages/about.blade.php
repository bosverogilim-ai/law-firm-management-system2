@extends('layouts.app')

@section('title', 'About the Firm')

@php
    $about = $about ?? collect();
    $sec  = fn ($k) => $about->get($k);
    $vis  = fn ($k) => ! $about->has($k) || optional($about->get($k))->is_active;
@endphp

@section('content')
<!-- end of header -->


        @include('partials.page-banner', ['pageKey' => 'about', 'defaultTitle' => 'About Us', 'defaultSubtitle' => 'Get to know Valour Chambers'])


        @if($vis('about'))
        @php
            $s    = $sec('about');
            $col1 = optional($s)->extra('col1') ?: 'Valour Chambers is a full-service law firm committed to delivering exceptional legal counsel across a wide range of practice areas. Founded on the principles of integrity, excellence and client service, we have earned the trust of individuals, businesses and institutions who rely on us to navigate the complexities of the law with precision and dedication.';
            $col2 = optional($s)->extra('col2') ?: 'Our team of experienced attorneys brings deep expertise in commercial law, dispute resolution, real estate, family law and more. We understand that every client\'s situation is unique, which is why we tailor our legal strategies to meet your specific needs — delivering practical, results-driven advice that protects your interests at every stage.';
            $col3 = optional($s)->extra('col3') ?: 'At Valour Chambers, we believe access to justice is a right, not a privilege. We are dedicated to making high-quality legal services accessible, transparent and effective. Whether you are an individual facing a personal legal challenge or a corporation requiring sophisticated transactional support, we stand ready to serve you with the highest standards of professionalism.';
        @endphp
        <!-- start about-columns-section -->
        <section class="about-columns-section section-padding">
            <div class="container">
                <div class="section-title-centered text-center" style="margin-bottom:36px;">
                    @if(optional($s)->subtitle)
                    <span class="sub">{{ $s->subtitle }}</span>
                    @endif
                    @if(optional($s)->title)
                    <h2>{{ $s->title }}</h2>
                    @endif
                </div>
                <div class="row about-text-cols">
                    <div class="col col-lg-4 col-md-6">
                        <p>{{ $col1 }}</p>
                    </div>
                    <div class="col col-lg-4 col-md-6">
                        <p>{{ $col2 }}</p>
                    </div>
                    <div class="col col-lg-4 col-md-12">
                        <p>{{ $col3 }}</p>
                    </div>
                </div>
                @if(optional($s)->button_text || optional($s)->button_link)
                <div class="row">
                    <div class="col text-center" style="margin-top:28px;">
                        <a href="{{ optional($s)->button_link ?: '/contact' }}" class="theme-btn">{{ optional($s)->button_text ?: 'Get In Touch' }}</a>
                    </div>
                </div>
                @endif
            </div>
        </section>
        <!-- end about-columns-section -->
        @endif


        @if($vis('features'))
        @php
            $s = $sec('features');
        @endphp
        <!-- start feature-section -->
        <section class="feature-section section-padding">
            <div class="container">
                <div class="row">
                    <div class="col col-lg-3 col-sm-6">
                        <div class="info-col"@if(optional($s)->image) style="background-image: url('{{ media_url(optional($s)->image) }}');"@endif>
                            <h4>{{ optional($s)->title }}</h4>
                            <a href="{{ optional($s)->button_link ?: '/contact' }}" class="theme-btn-s2">{{ optional($s)->button_text ?: 'Contact with us' }}</a>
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


        @if($vis('history'))
        @php
            $hs = $sec('history');
            $milestones = optional($hs)->extra('milestones', []) ?? [];
            if (empty($milestones)) {
                $milestones = [
                    ['year' => '2011', 'event' => 'Started The Company',  'text' => 'Valour Chambers was founded with a commitment to providing accessible, high-quality legal services to clients across Nigeria.'],
                    ['year' => '2013', 'event' => 'Reached a Milestone',  'text' => 'Expanded our practice areas and welcomed our first team of specialist attorneys, growing our capacity to serve more clients.'],
                    ['year' => '2015', 'event' => 'Won a Major Award',     'text' => 'Recognised nationally for excellence in legal practice and client service, affirming our dedication to the rule of law.'],
                    ['year' => '2017', 'event' => 'Opened a New Office',   'text' => 'Opened a second office to better serve clients in more regions and bring justice closer to those who need it most.'],
                ];
            }
        @endphp
        <!-- start history-section -->
        <section class="history-section section-padding">
            <div class="container">
                <div class="row">
                    <div class="col col-lg-6 col-lg-offset-3 col-md-8 col-md-offset-2 col-sm-10 col-sm-offset-1">
                        <div class="section-title-s3">
                            <span>{{ optional($hs)->subtitle ?: 'Story' }}</span>
                            <h2>{{ optional($hs)->title ?: 'The Story of Us' }}</h2>
                            @if(optional($hs)->body)
                            <p>{{ $hs->body }}</p>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col col-lg-8 col-lg-offset-2 col-md-10 col-md-offset-1">
                        <div class="history-grids">
                            @foreach($milestones as $i => $m)
                            @php
                                $side = $i % 2 === 0 ? 'grid-s1' : 'grid-s2';
                            @endphp
                            <div class="grid {{ $side }} clearfix">
                                @if($i % 2 === 0)
                                <div class="time-title">
                                    <h3>{{ $m['year'] ?? '' }}</h3>
                                    <h4>{{ $m['event'] ?? '' }}</h4>
                                </div>
                                <div class="details"><p>{{ $m['text'] ?? '' }}</p></div>
                                @else
                                <div class="details"><p>{{ $m['text'] ?? '' }}</p></div>
                                <div class="time-title">
                                    <h3>{{ $m['year'] ?? '' }}</h3>
                                    <h4>{{ $m['event'] ?? '' }}</h4>
                                </div>
                                @endif
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div> <!-- end container -->
        </section>
        <!-- end history-section -->
        @endif


        @php
            $hs = ($home ?? collect())->get('testimonials');
        @endphp
        @if(!$hs || $hs->is_active)
        <!-- start testimonials-section -->
        <section class="testimonials-section testimonials-pg-section section-padding">
            <div class="container">
                <div class="row">
                    <div class="col col-lg-5">
                        <div class="section-title-s4">
                            <span>{{ optional($hs)->subtitle ?? 'Testimonials' }}</span>
                            <h2>{{ optional($hs)->title ?? 'What our Clients say About us' }}</h2>
                            <p>{{ optional($hs)->body }}</p>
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
        @php
            $s = $sec('cta');
        @endphp
        <!-- start cta-section -->
        <section class="cta-section about-pg-cta-section">
            <div class="container">
                <div class="row">
                    <div class="col col-xs-12">
                        <div class="cta-conetnt">
                            <div class="cta-logo">
                                <img src="{{ media_url(optional($s)->image, 'assets/images/cta-logo.png') }}" alt>
                            </div>
                            <h5>{{ optional($s)->subtitle }}</h5>
                            <h2>{{ optional($s)->title }}</h2>
                            <a href="{{ optional($s)->button_link ?: '/consultation' }}" class="theme-btn-s3">{{ optional($s)->button_text ?: 'Make An Appointment' }}</a>
                        </div>
                    </div>
                </div>
            </div> <!-- end container -->
        </section>
        <!-- end cta-section -->
        @endif


        <!-- start team-section -->
        <section class="team-section section-padding">
            <div class="container">
                <div class="row">
                    @php
                        $ht = ($home ?? collect())->get('team');
                    @endphp
                    @if(!$ht || $ht->is_active)
                    <div class="col col-lg-6 col-lg-offset-3 col-md-8 col-md-offset-2 col-sm-10 col-sm-offset-1">
                        <div class="section-title-s3">
                            <span>{{ optional($ht)->subtitle ?? 'Qualified Attorneys' }}</span>
                            <h2>{{ optional($ht)->title ?? 'Meet Our Experts' }}</h2>
                            <p>{{ optional($ht)->body }}</p>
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
                @endif
            </div> <!-- end container -->
        </section>
        <!-- end team-section -->


        @php
            $hb = ($home ?? collect())->get('blog');
        @endphp
        @if(!$hb || $hb->is_active)
        <!-- start blog-section -->
        <section class="blog-section section-padding">
            <div class="container">
                <div class="row">
                    <div class="col col-lg-6 col-lg-offset-3 col-md-8 col-md-offset-2 col-sm-10 col-sm-offset-1">
                        <div class="section-title-s3 text-center">
                            <span>{{ optional($hb)->subtitle ?? 'Latest Blog' }}</span>
                            <h2>{{ optional($hb)->title ?? 'Check Our Latest Tips & News' }}</h2>
                            @if(optional($hb)->body)<p>{{ $hb->body }}</p>@endif
                        </div>
                    </div>
                </div>
                <div class="blog-grids">
                    @foreach(($posts ?? collect()) as $post)
                    <div class="grid">
                        <div class="entry-media">
                            <img src="{{ media_url($post->featured_image, 'assets/images/blog/img-1.jpg') }}" alt="{{ $post->title }}">
                        </div>
                        <div class="entry-details">
                            <div class="cat">{{ $post->category?->name ?? 'Legal Insights' }}</div>
                            <h3><a href="{{ route('blog.show', $post->slug) }}">{{ \Illuminate\Support\Str::limit($post->title, 55) }}</a></h3>
                            <a href="{{ route('blog.show', $post->slug) }}" class="read-more">Read More</a>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="text-center" style="margin-top:36px;">
                    <a href="{{ route('blog.index') }}" class="theme-btn">View All Blogs</a>
                </div>
            </div>
        </section>
        <!-- end blog-section -->
        @endif
@endsection

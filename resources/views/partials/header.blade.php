@php($settings = $settings ?? \App\Models\SiteSetting::cached())
<!-- start header -->
<header id="header" class="site-header header-style-1">
    <div class="topbar">
        <div class="container">
            <div class="row">
                <div class="col col-md-10">
                    <div class="contact-info">
                        <ul class="clearfix">
                            <li><span>Bizi Arayın:</span> {{ $settings['contact_phone'] ?? '+90 (216) 000 00 00' }}</li>
                            <li><span>E-posta:</span> {{ $settings['contact_email'] ?? 'info@atmacahukuk.com' }}</li>
                        </ul>
                    </div>
                </div>
                <div class="col col-md-2">
                    <div class="social">
                        <ul class="clearfix">
                            @foreach([
                                'social_facebook'  => 'ti-facebook',
                                'social_twitter'   => 'ti-twitter-alt',
                                'social_linkedin'  => 'ti-linkedin',
                                'social_instagram' => 'ti-instagram',
                            ] as $key => $icon)
                                @php($url = trim($settings[$key] ?? ''))
                                @if($url && $url !== '#')
                                    <li><a href="{{ $url }}" target="_blank" rel="noopener"><i class="{{ $icon }}"></i></a></li>
                                @endif
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div> <!-- end topbar -->

    <nav class="navigation navbar navbar-default">
        <div class="container">
            <div class="navbar-header">
                <button type="button" class="open-btn">
                    <span class="sr-only">Menüyü Aç/Kapat</span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
                {{-- Both lockups ship in the markup and CSS picks one. script.js clones
                     this whole nav into the sticky bar, which is dark, so the standard
                     logo's black wordmark is unreadable there and the white one is used
                     instead. A clone can't be given a different src, hence two <img>. --}}
                <a class="navbar-brand" href="{{ route('home') }}">
                    <img class="logo-default"
                         src="{{ !empty($settings['logo']) ? asset('storage/'.$settings['logo']) : asset('assets/images/logo.png') }}"
                         alt="{{ $settings['site_name'] ?? 'Atmaca Hukuk Bürosu' }}">
                    @if(!empty($settings['logo_inverse']))
                        <img class="logo-inverse"
                             src="{{ asset('storage/'.$settings['logo_inverse']) }}"
                             alt="{{ $settings['site_name'] ?? 'Atmaca Hukuk Bürosu' }}">
                    @endif
                </a>
            </div>
            <div id="navbar" class="navbar-collapse collapse navbar-right navigation-holder">
                <button class="close-navbar"><i class="ti-close"></i></button>
                <ul class="nav navbar-nav">
                    <li><a href="{{ route('home') }}">Ana Sayfa</a></li>
                    <li class="menu-item-has-children">
                        <a href="{{ route('about') }}">Kurumsal</a>
                        <ul class="sub-menu">
                            <li><a href="{{ route('about') }}">Hakkımızda</a></li>
                            <li><a href="{{ route('attorneys.index') }}">Ekibimiz</a></li>
                            <li><a href="{{ route('testimonials') }}">Müvekkil Yorumları</a></li>
                            <li><a href="{{ route('faqs') }}">Sıkça Sorulan Sorular</a></li>
                            <li><a href="{{ route('careers') }}">Kariyer</a></li>
                        </ul>
                    </li>
                    <li class="menu-item-has-children">
                        <a href="{{ route('practice-areas.index') }}">Çalışma Alanlarımız</a>
                        <ul class="sub-menu">
                            @foreach(($navPracticeAreas ?? collect()) as $pa)
                                <li><a href="{{ route('practice-areas.show', $pa->slug) }}">{{ $pa->title }}</a></li>
                            @endforeach
                        </ul>
                    </li>
                    <li class="menu-item-has-children">
                        <a href="{{ route('case-studies.index') }}">Emsal Kararlar</a>
                        <ul class="sub-menu">
                            <li><a href="{{ route('case-studies.index') }}">Dava Örnekleri</a></li>
                        </ul>
                    </li>
                    <li class="menu-item-has-children">
                        <a href="{{ route('blog.index') }}">Yayınlar</a>
                        <ul class="sub-menu">
                            <li><a href="{{ route('blog.index') }}">Hukuki Makaleler & Blog</a></li>
                            <li><a href="{{ route('resources') }}">Dilekçe & Kaynaklar</a></li>
                            <li><a href="{{ route('locations') }}">Ofis Adresimiz</a></li>
                        </ul>
                    </li>
                    <li><a href="{{ route('contact') }}">İletişim</a></li>
                </ul>
            </div><!-- end of nav-collapse -->

            <div class="cart-search-contact">
                <div class="header-search-form-wrapper">
                    <button class="search-toggle-btn"><i class="fi flaticon-magnifying-glass"></i></button>
                    <div class="header-search-form">
                        <form action="{{ route('blog.index') }}" method="get">
                            <div>
                                <input type="text" name="q" class="form-control" placeholder="Site içinde ara...">
                                <button type="submit"><i class="ti-search"></i></button>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="header-cunsalt-btn">
                    <a class="theme-btn" href="{{ route('consultation') }}">Ön Görüşme Talebi</a>
                </div>
            </div>
        </div>
    </nav>
</header>
<!-- end of header -->

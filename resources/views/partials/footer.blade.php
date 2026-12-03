@php($settings = $settings ?? \App\Models\SiteSetting::cached())
<!-- start site-footer -->
<footer class="site-footer">
    <div class="social-newsletter-area">
        <div class="container">
            <div class="row">
                <div class="col col-xs-12">
                    <div class="social-newsletter-content clearfix">
                        <div class="social-area">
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
                        <div class="logo-area">
                            <img src="{{ !empty($settings['footer_logo']) ? asset('storage/'.$settings['footer_logo']) : asset('assets/images/footer-logo.png') }}" alt="{{ $settings['site_name'] ?? 'Atmaca Hukuk Bürosu' }}">
                        </div>
                        <div class="newsletter-area">
                            <div class="inner">
                                <h3>Hukuk Bülteni</h3>
                                <form action="{{ route('newsletter.subscribe') }}" method="post">
                                    @csrf
                                    <div class="input-1">
                                        <input type="email" name="email" class="form-control" placeholder="E-posta Adresiniz *" required>
                                    </div>
                                    <div class="submit clearfix">
                                        <button type="submit"><i class="fi flaticon-paper-plane"></i></button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="upper-footer">
        <div class="container">
            <div class="row">
                <div class="col col-lg-3 col-md-3 col-sm-6">
                    <div class="widget about-widget">
                        <div class="widget-title"><h3>Hakkımızda</h3></div>
                        <p>{{ $settings['footer_about'] ?? 'Atmaca Hukuk Bürosu; dürüstlük, mesleki etik ve çözüm odaklı yaklaşımıyla müvekkillerine kapsamlı hukuki danışmanlık ve avukatlık hizmeti sunmaktadır.' }}</p>
                    </div>
                </div>
                <div class="col col-lg-3 col-md-3 col-sm-6">
                    <div class="widget contact-widget service-link-widget">
                        <div class="widget-title"><h3>Adresimiz</h3></div>
                        <ul>
                            <li>{{ $settings['contact_address'] ?? 'Cevizli Mah. Kartal / İstanbul' }}</li>
                            <li><span>Telefon:</span> {{ $settings['contact_phone'] ?? '+90 (216) 000 00 00' }}</li>
                            <li><span>E-posta:</span> {{ $settings['contact_email'] ?? 'info@atmacahukuk.com' }}</li>
                            <li><span>Çalışma Saatleri:</span> {{ $settings['office_hours'] ?? '09:00 - 18:00' }}</li>
                        </ul>
                    </div>
                </div>
                <div class="col col-lg-3 col-md-3 col-sm-6">
                    <div class="widget link-widget">
                        <div class="widget-title"><h3>Hızlı Bağlantılar</h3></div>
                        <ul>
                            <li><a href="{{ route('about') }}">Hakkımızda</a></li>
                            <li><a href="{{ route('practice-areas.index') }}">Hizmetlerimiz</a></li>
                            <li><a href="{{ route('contact') }}">İletişim</a></li>
                            <li><a href="{{ route('attorneys.index') }}">Ekibimiz</a></li>
                        </ul>
                        <ul>
                            <li><a href="{{ route('faqs') }}">Sıkça Sorulan Sorular</a></li>
                            <li><a href="{{ route('testimonials') }}">Müvekkil Yorumları</a></li>
                            <li><a href="{{ route('blog.index') }}">Hukuki Haberler</a></li>
                            <li><a href="{{ route('careers') }}">Kariyer</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col col-lg-3 col-md-3 col-sm-6">
                    <div class="widget link-widget line-widget-2">
                        <div class="widget-title"><h3>Çalışma Alanlarımız</h3></div>
                        <ul>
                            @foreach(($navPracticeAreas ?? collect())->take(4) as $pa)
                                <li><a href="{{ route('practice-areas.show', $pa->slug) }}">{{ $pa->title }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="lower-footer">
        <div class="container">
            <div class="row">
                <div class="separator"></div>
                <div class="col col-xs-12">
                    <p class="copyright">Telif Hakkı &copy; {{ date('Y') }} {{ $settings['site_name'] ?? 'Atmaca Hukuk Bürosu' }}. Tüm hakları saklıdır.</p>
                    <div class="extra-link">
                        <ul>
                            <li><a href="{{ route('contact') }}">Gizlilik Politikası</a></li>
                            <li><a href="{{ route('contact') }}">Kullanım Koşulları</a></li>
                            <li><a href="{{ route('about') }}">Hakkımızda</a></li>
                            <li><a href="{{ route('faqs') }}">SSS</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
<!-- end site-footer -->

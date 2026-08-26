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
                            <img src="{{ !empty($settings['footer_logo']) ? asset('storage/'.$settings['footer_logo']) : asset('assets/images/footer-logo.png') }}" alt="{{ $settings['site_name'] ?? 'Valour Chambers' }}">
                        </div>
                        <div class="newsletter-area">
                            <div class="inner">
                                <h3>Newsletter</h3>
                                <form action="{{ route('newsletter.subscribe') }}" method="post">
                                    @csrf
                                    <div class="input-1">
                                        <input type="email" name="email" class="form-control" placeholder="Email Address *" required>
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
                        <div class="widget-title"><h3>About us</h3></div>
                        <p>{{ $settings['footer_about'] ?? 'Valour Chambers is a full-service law firm dedicated to providing exceptional legal representation with integrity, valour, and unwavering commitment to our clients.' }}</p>
                    </div>
                </div>
                <div class="col col-lg-3 col-md-3 col-sm-6">
                    <div class="widget contact-widget service-link-widget">
                        <div class="widget-title"><h3>Our Address</h3></div>
                        <ul>
                            <li>{{ $settings['contact_address'] ?? '45 New Avenue, Boston Town' }}</li>
                            <li><span>Phone:</span> {{ $settings['contact_phone'] ?? '84667441' }}</li>
                            <li><span>Email:</span> {{ $settings['contact_email'] ?? 'info@valourchambers.com' }}</li>
                            <li><span>Office Time:</span> {{ $settings['office_hours'] ?? '10AM - 5PM' }}</li>
                        </ul>
                    </div>
                </div>
                <div class="col col-lg-3 col-md-3 col-sm-6">
                    <div class="widget link-widget">
                        <div class="widget-title"><h3>Useful Links</h3></div>
                        <ul>
                            <li><a href="{{ route('about') }}">About us</a></li>
                            <li><a href="{{ route('practice-areas.index') }}">Our Services</a></li>
                            <li><a href="{{ route('contact') }}">Contact us</a></li>
                            <li><a href="{{ route('attorneys.index') }}">Meet Team</a></li>
                        </ul>
                        <ul>
                            <li><a href="{{ route('faqs') }}">FAQ</a></li>
                            <li><a href="{{ route('testimonials') }}">Testimonials</a></li>
                            <li><a href="{{ route('blog.index') }}">News</a></li>
                            <li><a href="{{ route('careers') }}">Careers</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col col-lg-3 col-md-3 col-sm-6">
                    <div class="widget link-widget line-widget-2">
                        <div class="widget-title"><h3>Practice Area</h3></div>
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
                    <p class="copyright">Copyright &copy; {{ date('Y') }} {{ $settings['site_name'] ?? 'Valour Chambers' }}. All rights reserved.</p>
                    <div class="extra-link">
                        <ul>
                            <li><a href="{{ route('contact') }}">Privacy & Policy</a></li>
                            <li><a href="{{ route('contact') }}">Terms</a></li>
                            <li><a href="{{ route('about') }}">About us</a></li>
                            <li><a href="{{ route('faqs') }}">FAQ</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
<!-- end site-footer -->

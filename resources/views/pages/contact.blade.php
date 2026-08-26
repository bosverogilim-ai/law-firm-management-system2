@extends('layouts.app')

@section('title', 'Contact Us')

@php
    $sections = $sections ?? collect();
    $sec = fn ($k) => $sections->get($k);
    $vis = fn ($k) => ! $sections->has($k) || optional($sections->get($k))->is_active;
@endphp

@section('content')
<!-- end of header -->

        @include('partials.page-banner', ['pageKey' => 'contact', 'defaultTitle' => 'Contact Us', 'defaultSubtitle' => 'We are here to help'])

        <!-- start contact-section-s3 -->
        <section class="contact-section-s3 contact-pg-section">
            @php
                $si = $sec('info');
                $sf = $sec('form');
            @endphp
            <div class="content-area clearfix">
                <div class="contact-info-col">
                    <div class="contact-info">
                        <ul>
                            <li>
                                <i class="fi flaticon-home-3"></i>
                                <h4>Head Office</h4>
                                <p>{{ optional($si)->extra('address') ?: '54, Adeola Odeku Street, Victoria Island, Lagos' }}</p>
                            </li>
                            <li>
                                <i class="fi flaticon-email"></i>
                                <h4>Email Address</h4>
                                <p>{{ optional($si)->extra('email') ?: 'info@valourchambers.com' }}</p>
                            </li>
                            <li>
                                <i class="fi flaticon-support"></i>
                                <h4>Telephone</h4>
                                <p>{{ optional($si)->extra('phone') ?: '+234 802 336 3250' }}</p>
                            </li>
                            <li>
                                <i class="fi flaticon-clock"></i>
                                <h4>Office Hour</h4>
                                <p>{{ optional($si)->extra('hours') ?: 'Mon–Fri: 8am – 6pm' }}</p>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="contact-form-col">
                    <div class="section-title-s2">
                        <div class="icon"><i class="fi flaticon-balance"></i></div>
                        <span>{{ optional($sf)->subtitle ?: 'Contact form' }}</span>
                        <h2>{{ optional($sf)->title ?: 'Need Consultancy, Request A Free Quote' }}</h2>
                        @if(optional($sf)->body)<p>{{ $sf->body }}</p>@endif
                    </div>
                    <div class="contact-form">
                        <form method="post" class="contact-validation-active" id="contact-form-main">
                            <div>
                                <input type="text" class="form-control" name="name" id="name" placeholder="Name*">
                            </div>
                            <div>
                                <input type="email" class="form-control" name="email" id="email" placeholder="Email*">
                            </div>
                            <div>
                                <input type="text" class="form-control" name="phone" id="phone" placeholder="Phone*">
                            </div>
                            <div>
                                <select name="subject" class="form-control">
                                    <option disabled="disabled" selected>Contact subject</option>
                                    <option>General Enquiry</option>
                                    <option>Legal Consultation</option>
                                    <option>Partnership</option>
                                    <option>Other</option>
                                </select>
                            </div>
                            <div class="fullwidth">
                                <textarea class="form-control" name="note" id="note" placeholder="Case Description..."></textarea>
                            </div>
                            <div class="submit-area">
                                <button type="submit" class="theme-btn">Submit It Now</button>
                                <div id="loader"><i class="ti-reload"></i></div>
                            </div>
                            <div class="clearfix error-handling-messages">
                                <div id="success">Thank you</div>
                                <div id="error">Error occurred while sending email. Please try again later.</div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>
        <!-- end contact-section-s3 -->

        <!-- start contact-map -->
        <section class="contact-map-section">
            <h2 class="hidden">Contact map</h2>
            <div class="contact-map">
                @php $mapUrl = optional($si)->extra('map_url') ?: 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3964.7277098689835!2d3.4209817!3d6.4280572!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x103bf53aec4dd92d%3A0x4e29e8b05e1f3a1e!2sVictoria%20Island%2C%20Lagos!5e0!3m2!1sen!2sng!4v1700000000000'; @endphp
                <iframe src="{{ $mapUrl }}" allowfullscreen loading="lazy"></iframe>
            </div>
        </section>
        <!-- end contact-map -->
@endsection

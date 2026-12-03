@extends('layouts.app')

@section('title', 'İletişim')

@php
    $sections = $sections ?? collect();
    $sec = fn ($k) => $sections->get($k);
    $vis = fn ($k) => ! $sections->has($k) || optional($sections->get($k))->is_active;
@endphp

@section('content')
<!-- end of header -->

        @include('partials.page-banner', ['pageKey' => 'contact', 'defaultTitle' => 'İletişim', 'defaultSubtitle' => 'Hukuki süreçleriniz için bizimle iletişime geçebilirsiniz'])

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
                                <h4>Merkez Ofisimiz</h4>
                                <p>{{ optional($si)->extra('address') ?: 'Cevizli Mah. Kartal / İstanbul' }}</p>
                            </li>
                            <li>
                                <i class="fi flaticon-email"></i>
                                <h4>E-posta Adresimiz</h4>
                                <p>{{ optional($si)->extra('email') ?: 'info@atmacahukuk.com' }}</p>
                            </li>
                            <li>
                                <i class="fi flaticon-support"></i>
                                <h4>Telefon</h4>
                                <p>{{ optional($si)->extra('phone') ?: '+90 (216) 000 00 00' }}</p>
                            </li>
                            <li>
                                <i class="fi flaticon-clock"></i>
                                <h4>Çalışma Saatleri</h4>
                                <p>{{ optional($si)->extra('hours') ?: 'Pzt–Cmt: 09:00 – 18:00' }}</p>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="contact-form-col">
                    <div class="section-title-s2">
                        <div class="icon"><i class="fi flaticon-balance"></i></div>
                        <span>{{ optional($sf)->subtitle ?: 'İletişim Formu' }}</span>
                        <h2>{{ optional($sf)->title ?: 'Hukuki Bilgi ve Ön Görüşme Talebi' }}</h2>
                        @if(optional($sf)->body)<p>{{ $sf->body }}</p>@endif
                    </div>
                    <div class="contact-form">
                        <form method="post" class="contact-validation-active" id="contact-form-main">
                            <div>
                                <input type="text" class="form-control" name="name" id="name" placeholder="Adınız Soyadınız*">
                            </div>
                            <div>
                                <input type="email" class="form-control" name="email" id="email" placeholder="E-posta Adresiniz*">
                            </div>
                            <div>
                                <input type="text" class="form-control" name="phone" id="phone" placeholder="Telefon Numaranız*">
                            </div>
                            <div>
                                <select name="subject" class="form-control">
                                    <option disabled="disabled" selected>İletişim Konusu Seçiniz</option>
                                    <option>Genel Bilgi Talebi</option>
                                    <option>Hukuki Danışmanlık / Ön Görüşme</option>
                                    <option>Kurumsal İş Birliği</option>
                                    <option>Diğer</option>
                                </select>
                            </div>
                            <div class="fullwidth">
                                <textarea class="form-control" name="note" id="note" placeholder="Hukuki Konu / Mesajınız..."></textarea>
                            </div>
                            <div class="submit-area">
                                <button type="submit" class="theme-btn">Mesajı Gönder</button>
                                <div id="loader"><i class="ti-reload"></i></div>
                            </div>
                            <div class="clearfix error-handling-messages">
                                <div id="success">Mesajınız başarıyla iletildi, teşekkür ederiz.</div>
                                <div id="error">Mesaj gönderilirken bir hata oluştu. Lütfen daha sonra tekrar deneyiniz.</div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>
        <!-- end contact-section-s3 -->

        <!-- start contact-map -->
        <section class="contact-map-section">
            <h2 class="hidden">İletişim Haritası</h2>
            <div class="contact-map">
                @php $mapUrl = optional($si)->extra('map_url') ?: 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d24124.47166718193!2d29.1666!3d40.9167!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14cac4336e39827f%3A0x608e0ae971e8ddc2!2sCevizli%2C%20Kartal%2F%C4%B0stanbul!5e0!3m2!1str!2str!4v1700000000000'; @endphp
                <iframe src="{{ $mapUrl }}" allowfullscreen loading="lazy"></iframe>
            </div>
        </section>
        <!-- end contact-map -->
@endsection

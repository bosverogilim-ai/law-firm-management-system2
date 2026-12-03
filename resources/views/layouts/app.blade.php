<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="author" content="Atmaca Hukuk Bürosu">
    <meta name="description" content="@yield('meta_description', $settings['meta_description'] ?? 'Atmaca Hukuk Bürosu - Dürüstlük, mesleki etik ve çözüm odaklı yaklaşımla kapsamlı hukuki danışmanlık ve avukatlık hizmeti.')">

    <title>@yield('title', 'Atmaca Hukuk Bürosu') | {{ $settings['site_name'] ?? 'Atmaca Hukuk Bürosu' }}</title>

    @if(!empty($settings['favicon']))
        <link rel="icon" href="{{ asset('storage/'.$settings['favicon']) }}">
    @endif

    @include('partials.styles')
</head>

<body>
    <!-- start page-wrapper -->
    <div class="page-wrapper">

    <!-- start preloader -->
    <div class="preloader">
        <div class="sk-chase">
            <div class="sk-chase-dot"></div>
            <div class="sk-chase-dot"></div>
            <div class="sk-chase-dot"></div>
            <div class="sk-chase-dot"></div>
            <div class="sk-chase-dot"></div>
            <div class="sk-chase-dot"></div>
        </div>
    </div>
    <!-- end preloader -->

    @include('partials.header')

    @yield('content')

    @include('partials.footer')

    </div>
    <!-- end of page-wrapper -->

    @include('partials.whatsapp-fab')
    @include('partials.scripts')
</body>
</html>

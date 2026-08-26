@extends('layouts.app')
@section('title', 'Page Not Found')

@section('content')
@include('partials.page-title', ['title' => '404', 'subtitle' => 'The page you are looking for could not be found.'])

<section class="error-404-section section-padding">
    <div class="container">
        <div class="row">
            <div class="col col-xs-12">
                <div class="content clearfix" style="text-align:center">
                    <div class="error"><h2 style="font-size:120px;color:#019ba5;margin:0">404</h2></div>
                    <div class="error-message">
                        <h3>Oops! Page Not Found!</h3>
                        <p>We're sorry, but we can't seem to find the page you requested. The web address may have been typed incorrectly or the page may have moved.</p>
                        <a href="{{ route('home') }}" class="theme-btn">Back to Home</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

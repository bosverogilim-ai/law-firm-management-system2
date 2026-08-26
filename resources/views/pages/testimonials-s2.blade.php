@extends('layouts.app')

@section('title', 'Testimonials')

@section('content')
<!-- end of header -->


        <!-- start page-title -->
        <section class="page-title">
            <div class="container">
                <div class="row">
                    <div class="col col-xs-12">
                        <h2>Testimonials</h2>
                        <p>Gregor then turned to look out the window at the weather</p>
                    </div>
                </div> <!-- end row -->
            </div> <!-- end container -->
        </section>        
        <!-- end page-title -->


        <!-- start testimonials-section-s2 -->
        <section class="testimonials-section-s2 section-padding">
            <div class="container">
                <div class="row">
                    <div class="col col-xs-12">
                        <div class="testimonials-grids testimonials-slider-s2">
                            <div class="grid">
                                <i class="fi flaticon-left-quote"></i>
                                <p>Recently cut out of an illustrated magazine and housed in a nice, gilded frame. It showed a lady fitted out with a fur hat and</p>
                                <div class="client-info">
                                    <div class="img-holder">
                                        <img src="{{ asset('assets/images/testimonials/img-1.jpg') }}" alt>
                                    </div>
                                    <h3>Michel Jone</h3>
                                    <span>Creative Designer</span>
                                </div>
                            </div>
                            <div class="grid">
                                <i class="fi flaticon-left-quote"></i>
                                <p>Recently cut out of an illustrated magazine and housed in a nice, gilded frame. It showed a lady fitted out with a fur hat and</p>
                                <div class="client-info">
                                    <div class="img-holder">
                                        <img src="{{ asset('assets/images/testimonials/img-2.jpg') }}" alt>
                                    </div>
                                    <h3>Michel Jone</h3>
                                    <span>Creative Designer</span>
                                </div>
                            </div>
                            <div class="grid">
                                <i class="fi flaticon-left-quote"></i>
                                <p>Recently cut out of an illustrated magazine and housed in a nice, gilded frame. It showed a lady fitted out with a fur hat and</p>
                                <div class="client-info">
                                    <div class="img-holder">
                                        <img src="{{ asset('assets/images/testimonials/img-1.jpg') }}" alt>
                                    </div>
                                    <h3>Michel Jone</h3>
                                    <span>Creative Designer</span>
                                </div>
                            </div>
                            <div class="grid">
                                <i class="fi flaticon-left-quote"></i>
                                <p>Recently cut out of an illustrated magazine and housed in a nice, gilded frame. It showed a lady fitted out with a fur hat and</p>
                                <div class="client-info">
                                    <div class="img-holder">
                                        <img src="{{ asset('assets/images/testimonials/img-2.jpg') }}" alt>
                                    </div>
                                    <h3>Michel Jone</h3>
                                    <span>Creative Designer</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div> <!-- end container -->
        </section>
        <!-- end testimonials-section-s2 -->
@endsection

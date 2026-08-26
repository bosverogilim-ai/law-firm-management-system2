@extends('layouts.app')

@section('title', 'Case Results')

@section('content')
<!-- end of header -->


        <!-- start page-title -->
        <section class="page-title">
            <div class="container">
                <div class="row">
                    <div class="col col-xs-12">
                        <h2>Case studies</h2>
                        <p>Gregor then turned to look out the window at the weather</p>
                    </div>
                </div> <!-- end row -->
            </div> <!-- end container -->
        </section>        
        <!-- end page-title -->


        <!-- start case-studies-section-s2 -->
        <section class="case-studies-section-s2 case-studies-pg-s2 section-padding">
            <div class="container">
                <div class="row">
                    <div class="col col-lg-6 col-lg-offset-3 col-md-8 col-md-offset-2 col-sm-10 col-sm-offset-1">
                        <div class="section-title-s6">
                            <span>Here Our Best Work</span>
                            <h2>Recent Case Studies</h2>
                            <p>Maecenas tempus, tellus eget condimentum rhoncus, sem quam semper libero sit amet adipiscing</p>
                        </div>
                    </div>
                </div>
            </div> <!-- end container -->
            <div class="content-area">
                <div class="case-studies-grids case-studies-slider">
                    <div class="grid">
                        <div class="img-holder">
                            <img src="{{ asset('assets/images/case-studies/img-1.jpg') }}" alt>
                        </div>
                        <div class="overlay">
                            <div class="content">
                                <span class="cat">Law service</span>
                                <h3><a href="#">Personal Injury</a></h3>
                                <p>Covered the whole of her lower arm towards the viewer. Gregor then turned to look out the window</p>
                                <a href="#"><i class="ti-arrow-circle-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="grid">
                        <div class="img-holder">
                            <img src="{{ asset('assets/images/case-studies/img-2.jpg') }}" alt>
                        </div>
                        <div class="overlay">
                            <div class="content">
                                <span class="cat">Law service</span>
                                <h3><a href="#">Personal Injury</a></h3>
                                <p>Covered the whole of her lower arm towards the viewer. Gregor then turned to look out the window</p>
                                <a href="#"><i class="ti-arrow-circle-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="grid">
                        <div class="img-holder">
                            <img src="{{ asset('assets/images/case-studies/img-6.jpg') }}" alt>
                        </div>
                        <div class="overlay">
                            <div class="content">
                                <span class="cat">Law service</span>
                                <h3><a href="#">Personal Injury</a></h3>
                                <p>Covered the whole of her lower arm towards the viewer. Gregor then turned to look out the window</p>
                                <a href="#"><i class="ti-arrow-circle-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="grid">
                        <div class="img-holder">
                            <img src="{{ asset('assets/images/case-studies/img-4.jpg') }}" alt>
                        </div>
                        <div class="overlay">
                            <div class="content">
                                <span class="cat">Law service</span>
                                <h3><a href="#">Personal Injury</a></h3>
                                <p>Covered the whole of her lower arm towards the viewer. Gregor then turned to look out the window</p>
                                <a href="#"><i class="ti-arrow-circle-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="grid">
                        <div class="img-holder">
                            <img src="{{ asset('assets/images/case-studies/img-7.jpg') }}" alt>
                        </div>
                        <div class="overlay">
                            <div class="content">
                                <span class="cat">Law service</span>
                                <h3><a href="#">Personal Injury</a></h3>
                                <p>Covered the whole of her lower arm towards the viewer. Gregor then turned to look out the window</p>
                                <a href="#"><i class="ti-arrow-circle-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="grid">
                        <div class="img-holder">
                            <img src="{{ asset('assets/images/case-studies/img-1.jpg') }}" alt>
                        </div>
                        <div class="overlay">
                            <div class="content">
                                <span class="cat">Law service</span>
                                <h3><a href="#">Personal Injury</a></h3>
                                <p>Covered the whole of her lower arm towards the viewer. Gregor then turned to look out the window</p>
                                <a href="#"><i class="ti-arrow-circle-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- end case-studies-section-s2 -->
@endsection

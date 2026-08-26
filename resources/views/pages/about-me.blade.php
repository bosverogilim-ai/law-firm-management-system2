@extends('layouts.app')

@section('title', 'About')

@section('content')
<!-- end of header -->


        <!-- start page-title -->
        <section class="page-title">
            <div class="container">
                <div class="row">
                    <div class="col col-xs-12">
                        <h2>About us</h2>
                        <p>Gregor then turned to look out the window at the weather</p>
                    </div>
                </div> <!-- end row -->
            </div> <!-- end container -->
        </section>        
        <!-- end page-title -->

        
        <!-- start about-section -->
        <section class="about-section-s3 section-padding">
            <div class="container">
                <div class="row">
                    <div class="col col-md-4">
                        <div class="left-col">
                            <div class="section-title">
                                <div class="icon">
                                    <i class="fi flaticon-home-3"></i>
                                </div>
                                <span>About juristic</span>
                                <h2>We are the most populer law firm with various law services!</h2>
                                <p>Maecenas tempus, tellus eget condimentum rhoncus, sem quam semper libero, sit amet adipiscing sem neque sed ipsum</p>
                                <a href="#" class="more-about">Read More About us <i class="fi flaticon-next-1"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col col-md-4">
                        <div class="mid-col">
                            <img src="{{ asset('assets/images/about.jpg') }}" alt>
                        </div>
                    </div>
                    <div class="col col-md-4">
                        <div class="right-col">
                            <p>Maecenas tempus, tellus eget condimentum rhoncus, sem quam semper libero, sit amet adipiscing sem neque sed ipsum. Nam quam nunc, blandit vel, luctus pulvinar, hendrerit id, lorem. Maecenas nec odio et ante tincidunt tempus. Donec vitae sapien libero</p>

                            <div class="quoter">
                                <h4>Michel Jhon</h4>
                                <span>- CEO of the company</span>
                            </div>
                            <div class="signature">
                                <img src="{{ asset('assets/images/signature.png') }}" alt>
                            </div>
                        </div>
                    </div>
                </div>
            </div> <!-- end container -->
        </section>
        <!-- end about-section -->


        <!-- start service-section-s2 -->
        <section class="service-section-s2">
            <div class="container">
                <div class="row">
                    <div class="col col-xs-12">
                        <div class="service-grids clearfix">
                            <div class="grid">
                                <i class="fi flaticon-parents"></i>
                                <h3><a href="#">Family Law</a></h3>
                            </div>
                            <div class="grid">
                                <i class="fi flaticon-wounded"></i>
                                <h3><a href="#">Personal Injury</a></h3>
                            </div>
                            <div class="grid">
                                <i class="fi flaticon-thief"></i>
                                <h3><a href="#">Criminal Law</a></h3>
                            </div>
                            <div class="grid">
                                <i class="fi flaticon-mortarboard"></i>
                                <h3><a href="#">Education Law</a></h3>
                            </div>
                            <div class="grid">
                                <i class="fi flaticon-architecture-and-city"></i>
                                <h3><a href="#">Real Estate Law</a></h3>
                            </div>
                            <div class="grid">
                                <i class="fi flaticon-save-money"></i>
                                <h3><a href="#">Business Law</a></h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div> <!-- end container -->
        </section>
        <!-- end service-section-s2 -->


        <!-- start award-section -->
        <section class="award-section section-padding">
            <div class="container">
                <div class="row">
                    <div class="col col-lg-7 col-md-6">
                        <div class="section-title-s4">
                            <div class="icon">
                                <i class="fi flaticon-balance"></i>
                            </div>
                            <span>Awards</span>
                            <h2>Recently cut out of an illustrated magazine and housed in a nice, gilded frame. It showed a lady fitted out with</h2>
                            <p>Maecenas tempus, tellus eget condimentum rhoncus, sem quam semper libero, sit amet adipiscing sem neque sed ipsum. Nam quam nunc</p>
                        </div>
                    </div>
                    <div class="col col-lg-5 col-md-6">
                        <div class="award-slider">
                            <img src="{{ asset('assets/images/awards/img-1.jpg') }}" alt>
                            <img src="{{ asset('assets/images/awards/img-1.jpg') }}" alt>
                        </div>
                    </div>
                </div>
            </div> <!-- end container -->
        </section>
        <!-- end award-section -->


        <!-- start testimonials-section -->
        <section class="testimonials-section testimonials-pg-section section-padding">
            <div class="container">
                <div class="row">
                    <div class="col col-lg-5">
                        <div class="section-title-s4">
                            <div class="icon">
                                <i class="fi flaticon-blocks-with-angled-cuts"></i>
                            </div>
                            <span>Testimonials</span>
                            <h2>What our Clients say About us</h2>
                            <p>Maecenas tempus, tellus eget condimentum rhoncus, sem quam semper libero, sit amet adipiscing sem neque sed ipsum. Nam quam nuncIt showed a lady fitted out</p>
                        </div>
                    </div>
                    <div class="col col-lg-7">
                        <div class="testimonials-grids testimonials-slider">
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
                        </div>
                    </div>
                </div>
            </div> <!-- end container -->
        </section>
        <!-- end testimonials-section -->


        <!-- start cta-section -->
        <section class="cta-section about-pg-cta-section">
            <div class="container">
                <div class="row">
                    <div class="col col-xs-12">
                        <div class="cta-conetnt">
                            <div class="cta-logo">
                                <img src="{{ asset('assets/images/cta-logo.png') }}" alt>
                            </div>
                            <h5>Call us 24/7</h5>
                            <h2>545-75797-897</h2>
                            <a href="#" class="theme-btn-s3">Make An Appointment</a>
                        </div>
                    </div>
                </div>
            </div> <!-- end container -->
        </section>
        <!-- end cta-section -->


        <!-- start blog-section -->
        <section class="blog-section section-padding">
            <div class="container">
                <div class="row">
                    <div class="col col-lg-4">
                        <div class="section-title-s4">
                            <div class="icon">
                                <i class="fi flaticon-light-bulb"></i>
                            </div>
                            <span>Latest Blog</span>
                            <h2>Check Our Latest Tips & News</h2>
                            <p>Maecenas tempus, tellus eget condimentum rhoncus, sem quam semper libero, sit amet adipiscing sem neque sed ipsum. Nam quam nuncIt showed a lady fitted</p>
                            <a href="#" class="theme-btn">More Blog Post</a>
                        </div>
                    </div>
                    <div class="col col-lg-8">
                        <div class="blog-grids clearfix">
                            <div class="grid">
                                <div class="entry-media">
                                    <img src="{{ asset('assets/images/blog/img-1.jpg') }}" alt>
                                </div>
                                <div class="entry-details">
                                    <div class="cat">Adovcate, Law</div>
                                    <h3><a href="#">Provide insight into how canna businesspeople can use</a></h3>
                                    <a href="#" class="read-more">Read More</a>
                                </div>
                            </div>
                            <div class="grid">
                                <div class="entry-media">
                                    <img src="{{ asset('assets/images/blog/img-2.jpg') }}" alt>
                                </div>
                                <div class="entry-details">
                                    <div class="cat">Adovcate, Law</div>
                                    <h3><a href="#">Canna Law Blog is a forum for discussing the practical</a></h3>
                                    <a href="#" class="read-more">Read More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div> <!-- end container -->
        </section>
        <!-- end blog-section -->
@endsection

@extends('layouts.app')

@section('title', 'Attorney Profile')

@section('content')
<!-- end of header -->


        <!-- start page-title -->
        <section class="page-title">
            <div class="container">
                <div class="row">
                    <div class="col col-xs-12">
                        <h2>Team single</h2>
                        <p>Gregor then turned to look out the window at the weather</p>
                    </div>
                </div> <!-- end row -->
            </div> <!-- end container -->
        </section>        
        <!-- end page-title -->


        <!-- start team-sigle-section -->
        <section class="team-sigle-section section-padding">
            <div class="container">
                <div class="row">
                    <div class="col col-md-4">
                        <div class="team-single-sidebar">
                            <div class="widget attorney-widget">
                                <h3>Our Attorneys</h3>
                                <ul>
                                    <li class="current"><a href="#">Necter Budy</a></li>
                                    <li><a href="#">Flawer Ricky Donald</a></li>
                                    <li><a href="#">MR. Big Fella</a></li>
                                    <li><a href="#">Necter Budy</a></li>
                                    <li><a href="#">Flawer Ricky Donald</a></li>
                                    <li><a href="#">MR. Big Fella</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col col-md-8">
                        <div class="attorney-single-content">
                            <div class="attorney">
                                <div class="img-holder">
                                    <img src="{{ asset('assets/images/team-single/img-1.jpg') }}" alt=>
                                </div>
                                <div class="attorney-single-info">
                                    <div class="info">
                                        <h3>Necter Buddy</h3>
                                        <span>Family Lawyer</span>
                                        <ul>
                                            <li><i class="ti-mobile"></i><span>Phone: </span>654-54851-5447</li>
                                            <li><i class="ti-email"></i><span>Email: </span>necterbuddy@hotmail.com</li>
                                            <li><i class="ti-timer"></i><span>Experience: </span>11 Years</li>
                                            <li><i class="ti-location-pin"></i><span>Address: </span>45 big fella street, sweet home, Bela</li>
                                        </ul>
                                    </div>
                                    <div class="social">
                                        <ul>
                                            <li><a href="#"><i class="ti-facebook"></i></a></li>
                                            <li><a href="#"><i class="ti-twitter-alt"></i></a></li>
                                            <li><a href="#"><i class="ti-linkedin"></i></a></li>
                                            <li><a href="#"><i class="ti-pinterest"></i></a></li>
                                            <li><a href="#"><i class="ti-instagram"></i></a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="attorney-details">
                                <h2>About Me</h2>
                                <p>Samsa was a travelling salesman - and above it there hung a picture that he had recently cut out of an illustrated magazine and housed in a nice, gilded frame. It showed a lady fitted out with a fur hat and fur boa who sat upright, raising a heavy fur muff that covered the whole of her lower arm towards the viewer. Gregor then turned to look out the window at the dull weather</p>
                                <h2>Experience</h2>
                                <p>Above it there hung a picture that he had recently cut out of an illustrated magazine and housed in a nice, gilded frame. It showed a lady fitted out with a fur hat and fur boa who sat upright, raising a heavy fur muff that covered the whole of her lower arm towards the viewer. </p>
                                <h2>Education</h2>
                                <p>Above it there hung a picture that he had recently cut out of an illustrated magazine and housed in a nice, gilded frame. It showed a lady fitted out with a fur hat and fur boa</p>
                                <h2>Achievements</h2>
                                <ul>
                                    <li>- Best Lawert award 2017</li>
                                    <li>- Won 100 case in 2018</li>
                                    <li>- Specials awards for Famili law activity 2018</li>
                                    <li>- Super Lawyers’ Top 50 Lawyers in USA</li>
                                </ul>
                                <h2>Skills</h2>
                                <div class="skills">
                                    <div class="skill">
                                        <h6>Business Law</h6>
                                        <div class="progress">
                                            <div class="progress-bar" data-percent="85"></div>
                                        </div>
                                    </div>
                                    <div class="skill">
                                        <h6>Family Law</h6>
                                        <div class="progress">
                                            <div class="progress-bar" data-percent="95"></div>
                                        </div>
                                    </div>
                                    <div class="skill">
                                        <h6>Personal Injury</h6>
                                        <div class="progress">
                                            <div class="progress-bar" data-percent="92"></div>
                                        </div>
                                    </div>
                                    <div class="skill">
                                        <h6>Bankruptcy Cases</h6>
                                        <div class="progress">
                                            <div class="progress-bar" data-percent="95"></div>
                                        </div>
                                    </div>
                                </div>   
                                <h2>Contact Me</h2>
                                <div class="contact-form">
                                    <form method="post">
                                        <div>
                                            <input type="text" class="form-control" name="name" id="name" placeholder="Name*">
                                        </div>
                                        <div>
                                            <input type="email" class="form-control" name="email" id="email" placeholder="Email*">
                                        </div>
                                        <div class="fullwidth">
                                            <textarea class="form-control" name="note"  id="note" placeholder="Case Description..."></textarea>
                                        </div>
                                        <div class="submit-area">
                                            <button type="submit" class="theme-btn">Submit It Now</button>
                                        </div>
                                    </form>
                                </div> 
                            </div>
                        </div>
                    </div>
                </div>
            </div> <!-- end container -->
        </section>
        <!-- end team-sigle-section -->
@endsection

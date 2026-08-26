@extends('layouts.app')

@section('title', 'Legal Insights')

@section('content')
<!-- end of header -->


        <!-- start page-title -->
        <section class="page-title">
            <div class="container">
                <div class="row">
                    <div class="col col-xs-12">
                        <h2>Blog full width</h2>
                        <p>Gregor then turned to look out the window at the weather</p>
                    </div>
                </div> <!-- end row -->
            </div> <!-- end container -->
        </section>        
        <!-- end page-title -->


        <!-- start blog-pg-section -->
        <section class="blog-pg-section section-padding">
            <div class="container">
                <div class="row">
                    <div class="col col-md-10 col-md-offset-1">
                        <div class="blog-content">
                            <div class="post format-standard-image">
                                <div class="entry-media">
                                    <img src="{{ asset('assets/images/blog/img-4.jpg') }}" alt>
                                </div>
                                <div class="entry-details">
                                    <div class="cat">Adovcate, Law</div>
                                    <h3><a href="#">Most colorful personalities and powerful institutions, as well as original commentary</a></h3>
                                    <p>Collection of textile samples lay spread out on the table Samsa was a travelling salesman and above it there hung a picture that he had recently cut out of an illustrated magazine and housed in a nice, gilded frame. It showed a lady fitted out with</p>
                                    <a href="#" class="read-more">Read More</a>
                                </div>
                                <div class="entry-meta">
                                    <span>By: <a href="#">Admim</a> </span>
                                    <span>Date: 05 Jan 2020 </span>
                                </div>
                            </div>
                            <div class="post format-standard">
                                <div class="entry-details">
                                    <div class="cat">Adovcate, Law</div>
                                    <h3><a href="#">Provides comprehensive coverage of the Court</a></h3>
                                    <p>Collection of textile samples lay spread out on the table Samsa was a travelling salesman and above it there hung a picture that he had recently cut out of an illustrated magazine and housed in a nice, gilded frame. It showed a lady fitted out with</p>
                                    <a href="#" class="read-more">Read More</a>
                                </div>
                                <div class="entry-meta">
                                    <span>By: <a href="#">Admim</a> </span>
                                    <span>Date: 05 Jan 2020 </span>
                                </div>
                            </div>
                            <div class="post format-gallery">
                                <div class="entry-media post-slider">
                                    <img src="{{ asset('assets/images/blog/img-5.jpg') }}" alt>
                                    <img src="{{ asset('assets/images/blog/img-6.jpg') }}" alt>
                                </div>
                                <div class="entry-details">
                                    <div class="cat">Adovcate, Law</div>
                                    <h3><a href="#">Journalists devoted to coverage of the Supreme Court of the United States</a></h3>
                                    <p>Collection of textile samples lay spread out on the table Samsa was a travelling salesman and above it there hung a picture that he had recently cut out of an illustrated magazine and housed in a nice, gilded frame. It showed a lady fitted out with</p>
                                    <a href="#" class="read-more">Read More</a>
                                </div>
                                <div class="entry-meta">
                                    <span>By: <a href="#">Admim</a> </span>
                                    <span>Date: 05 Jan 2020 </span>
                                </div>
                            </div>
                            <div class="post format-quote">
                                <div class="entry-details">
                                    <div class="cat">Adovcate, Law</div>
                                    <h3><a href="#">Journalists devoted to coverage of the Supreme </a></h3>
                                    <p>Collection of textile samples lay spread out on the table Samsa was a travelling salesman and above it there hung a picture that he had recently cut out of an illustrated magazine and housed in a nice, gilded frame. It showed a lady fitted out with</p>
                                    <a href="#" class="read-more">Read More</a>
                                </div>
                                <div class="entry-meta">
                                    <span>By: <a href="#">Admim</a> </span>
                                    <span>Date: 05 Jan 2020 </span>
                                </div>
                            </div>
                            <div class="post format-video">
                                <div class="entry-media video-holder">
                                    <img src="{{ asset('assets/images/blog/img-6.jpg') }}" alt>
                                    <a href="https://www.youtube.com/embed/7e90gBu4pas?autoplay=1" class="video-btn" data-type="iframe">
                                        <i class="fi flaticon-play-button"></i>
                                    </a>
                                </div>
                                <div class="entry-details">
                                    <div class="cat">Adovcate, Law</div>
                                    <h3><a href="#">Journalists devoted to coverage of the Supreme Court of the United States</a></h3>
                                    <p>Collection of textile samples lay spread out on the table Samsa was a travelling salesman and above it there hung a picture that he had recently cut out of an illustrated magazine and housed in a nice, gilded frame. It showed a lady fitted out with</p>
                                    <a href="#" class="read-more">Read More</a>
                                </div>
                                <div class="entry-meta">
                                    <span>By: <a href="#">Admim</a> </span>
                                    <span>Date: 05 Jan 2020 </span>
                                </div>
                            </div>
                            <div class="pagination-wrapper pagination-wrapper-left">
                                <ul class="pg-pagination">
                                    <li>
                                        <a href="#" aria-label="Previous">
                                            <i class="fi flaticon-back"></i>
                                        </a>
                                    </li>
                                    <li class="active"><a href="#">1</a></li>
                                    <li><a href="#">2</a></li>
                                    <li><a href="#">3</a></li>
                                    <li>
                                        <a href="#" aria-label="Next">
                                            <i class="fi flaticon-next"></i>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div> <!-- end container -->
        </section>
        <!-- end blog-pg-section -->
@endsection

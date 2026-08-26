@extends('layouts.app')

@section('title', 'Legal Insights')

@section('content')
<!-- end of header -->


        <!-- start page-title -->
        <section class="page-title">
            <div class="container">
                <div class="row">
                    <div class="col col-xs-12">
                        <h2>Blog Left Sidebar</h2>
                        <p>Gregor then turned to look out the window at the weather</p>
                    </div>
                </div> <!-- end row -->
            </div> <!-- end container -->
        </section>        
        <!-- end page-title -->


        <!-- start blog-pg-section -->
        <section class="blog-pg-section blog-pg-left-sidebar section-padding">
            <div class="container">
                <div class="row">
                    <div class="col col-md-8 col-md-push-4">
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
                    <div class="col col-md-4 col-md-pull-8">
                        <div class="blog-sidebar">
                            <div class="widget search-widget">
                                <h3>Search</h3>
                                <form>
                                    <div>
                                        <input type="text" class="form-control" placeholder="Search Post..">
                                        <button type="submit"><i class="ti-search"></i></button>
                                    </div>
                                </form>
                            </div>
                            <div class="widget category-widget">
                                <h3>Categories</h3>
                                <ul>
                                    <li><a href="#">Family Law <span>(2)</span></a></li>
                                    <li><a href="#">Criminal Law <span>(3)</span></a></li>
                                    <li><a href="#">Financial Law <span>(7)</span></a></li>
                                    <li><a href="#">Delivery <span>(5)</span></a></li>
                                    <li><a href="#">Law service <span>(10)</span></a></li>
                                </ul>
                            </div>
                            <div class="widget recent-post-widget">
                                <h3>Recent post</h3>
                                <div class="posts">
                                    <div class="post">
                                        <div class="img-holder">
                                            <img src="{{ asset('assets/images/recent-posts/img-1.jpg') }}" alt>
                                        </div>
                                        <div class="details">
                                            <h4><a href="#">Lower arm towards the viewer grego over the</a></h4>
                                            <span class="date"><i class="ti-timer"></i>Jan 20 2020</span>
                                        </div>
                                    </div>
                                    <div class="post">
                                        <div class="img-holder">
                                            <img src="{{ asset('assets/images/recent-posts/img-2.jpg') }}" alt>
                                        </div>
                                        <div class="details">
                                            <h4><a href="#">Then turned to look out the window at the dull </a></h4>
                                            <span class="date"><i class="ti-timer"></i>Jan 20 2020</span>
                                        </div>
                                    </div>
                                    <div class="post">
                                        <div class="img-holder">
                                            <img src="{{ asset('assets/images/recent-posts/img-3.jpg') }}" alt>
                                        </div>
                                        <div class="details">
                                            <h4><a href="#">Window at the dull weather drops null</a></h4>
                                            <span class="date"><i class="ti-timer"></i>Jan 20 2020</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="widget tag-widget">
                                <h3>Tags</h3>
                                <ul>
                                    <li><a href="#">Practice area</a></li>
                                    <li><a href="#">Criminal Law</a></li>
                                    <li><a href="#">Law service</a></li>
                                    <li><a href="#">Family law</a></li>
                                    <li><a href="#">Real state</a></li>
                                    <li><a href="#">Financial law</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div> <!-- end container -->
        </section>
        <!-- end blog-pg-section -->
@endsection


    @extends('layout.app')
    @section('content')
        <main class="site-main">
            <!--================Hero Banner start =================-->
            <section class="mb-30px">
                <div class="container">
                    <div class="hero-banner">
                        <div class="hero-banner__content">
                            <h3>Tours & Travels</h3>
                            <h1>Amazing Places on earth</h1>
                            <h4>December 12, 2018</h4>
                        </div>
                    </div>
                </div>
            </section>
            <!--================Hero Banner end =================-->

            <!--================ Blog slider start =================-->
            <section>
                <div class="container">
                    <div class="owl-carousel owl-theme blog-slider">
                        @foreach ($sliderArticles as $sliderArticle)
                            <div class="card blog__slide text-center">
                                <div class="blog__slide__img">
                                    @if ($sliderArticle->image)
                                        <img class="card-img rounded-0" style="height: 200px;"
                                            src="{{ asset('storage/' . $sliderArticle->image) }}" alt="">
                                    @endif
                                </div>
                                <div class="blog__slide__content">
                                    <a class="blog__slide__label"
                                        href="#">{{ $sliderArticle->category->name ?? 'Fashion' }}</a>
                                    <h3><a href="#">{{ $sliderArticle->title }}</a></h3>
                                    <p>{{ $sliderArticle->created_at->format('F j, Y') }}</p>
                                </div>
                            </div>
                        @endforeach


                    </div>
                </div>
            </section>
            <!--================ Blog slider end =================-->

            <!--================ Start Blog Post Area =================-->
            <section class="blog-post-area section-margin mt-4">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-8">
                            @foreach ($articles as $article)
                                <div class="single-recent-blog-post" style="border: 1px solid black;">
                                    <div class="thumb">
                                        @if ($article->image)
                                            <img class="img-fluid" style="height: 400px ; width:100%;"
                                                src="{{ asset('storage/' . $article->image) }}" alt="">

                                        @endif
                                        <ul class="thumb-info">
                                            <li><a href="#"><i
                                                        class="ti-user"></i>{{ $article->user->name ?? 'Admin' }}</a></li>
                                            <li><a href="#"><i
                                                        class="ti-notepad"></i>{{ $article->created_at->format('F j, Y') }}</a>
                                            </li>
                                            <li><a href="#"><i
                                                        class="ti-themify-favicon"></i>{{ $article->comments->count() }}
                                                    Comments</a></li>
                                        </ul>
                                    </div>
                                    <div class="details mt-20">
                                        <a href="{{ route('articles.show', $article->id) }}">
                                            <h3>{{ $article->title }}</h3>
                                        </a>
                                        <p>{{ Str::limit($article->content, 100) }}</p>
                                        <a class="button" href="{{ route('articles.show', $article->id) }}">Read More <i
                                                class="ti-arrow-right"></i></a>
                                    </div>
                                </div>
                            @endforeach






                            <div class="row">
                                <div class="col-lg-12">
                                    <nav class="blog-pagination justify-content-center d-flex">
                                        <ul class="pagination">
                                         {{ $articles->links() }}

                                        </ul>
                                    </nav>
                                </div>
                            </div>
                        </div>

                        <!-- Start Blog Post Siddebar -->
                        <div class="col-lg-4 sidebar-widgets">
                            <div class="widget-wrap">
                                <div class="single-sidebar-widget newsletter-widget">
                                    <h4 class="single-sidebar-widget__title">Newsletter</h4>
                                    <div class="form-group mt-30">
                                        <div class="col-autos">
                                            <input type="text" class="form-control" id="inlineFormInputGroup"
                                                placeholder="Enter email" onfocus="this.placeholder = ''"
                                                onblur="this.placeholder = 'Enter email'">
                                        </div>
                                    </div>
                                    <button class="bbtns d-block mt-20 w-100">Subcribe</button>
                                </div>


                                <div class="single-sidebar-widget post-category-widget">
                                    <h4 class="single-sidebar-widget__title">Catgory</h4>
                                    <ul class="cat-list mt-20">
                                        <li>
                                            <a href="#" class="d-flex justify-content-between">
                                                <p>Technology</p>
                                                <p>(03)</p>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="#" class="d-flex justify-content-between">
                                                <p>Software</p>
                                                <p>(09)</p>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="#" class="d-flex justify-content-between">
                                                <p>Lifestyle</p>
                                                <p>(12)</p>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="#" class="d-flex justify-content-between">
                                                <p>Shopping</p>
                                                <p>(02)</p>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="#" class="d-flex justify-content-between">
                                                <p>Food</p>
                                                <p>(10)</p>
                                            </a>
                                        </li>
                                    </ul>
                                </div>

                                <div class="single-sidebar-widget popular-post-widget">
                                    <h4 class="single-sidebar-widget__title">Popular Post</h4>
                                    <div class="popular-post-list">
                                        <div class="single-post-list">
                                            <div class="thumb">
                                                <img class="card-img rounded-0" src="img/blog/thumb/thumb1.png"
                                                    alt="">
                                                <ul class="thumb-info">
                                                    <li><a href="#">Adam Colinge</a></li>
                                                    <li><a href="#">Dec 15</a></li>
                                                </ul>
                                            </div>
                                            <div class="details mt-20">
                                                <a href="blog-single.html">
                                                    <h6>Accused of assaulting flight attendant miktake alaways</h6>
                                                </a>
                                            </div>
                                        </div>
                                        <div class="single-post-list">
                                            <div class="thumb">
                                                <img class="card-img rounded-0" src="img/blog/thumb/thumb2.png"
                                                    alt="">
                                                <ul class="thumb-info">
                                                    <li><a href="#">Adam Colinge</a></li>
                                                    <li><a href="#">Dec 15</a></li>
                                                </ul>
                                            </div>
                                            <div class="details mt-20">
                                                <a href="blog-single.html">
                                                    <h6>Tennessee outback steakhouse the
                                                        worker diagnosed</h6>
                                                </a>
                                            </div>
                                        </div>
                                        <div class="single-post-list">
                                            <div class="thumb">
                                                <img class="card-img rounded-0" src="img/blog/thumb/thumb3.png"
                                                    alt="">
                                                <ul class="thumb-info">
                                                    <li><a href="#">Adam Colinge</a></li>
                                                    <li><a href="#">Dec 15</a></li>
                                                </ul>
                                            </div>
                                            <div class="details mt-20">
                                                <a href="blog-single.html">
                                                    <h6>Tennessee outback steakhouse the
                                                        worker diagnosed</h6>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="single-sidebar-widget tag_cloud_widget">
                                    <h4 class="single-sidebar-widget__title">Popular Post</h4>
                                    <ul class="list">
                                        <li>
                                            <a href="#">project</a>
                                        </li>
                                        <li>
                                            <a href="#">love</a>
                                        </li>
                                        <li>
                                            <a href="#">technology</a>
                                        </li>
                                        <li>
                                            <a href="#">travel</a>
                                        </li>
                                        <li>
                                            <a href="#">software</a>
                                        </li>
                                        <li>
                                            <a href="#">life style</a>
                                        </li>
                                        <li>
                                            <a href="#">design</a>
                                        </li>
                                        <li>
                                            <a href="#">illustration</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End Blog Post Siddebar -->
                </div>
            </section>
            <!--================ End Blog Post Area =================-->
        </main>
    @endsection

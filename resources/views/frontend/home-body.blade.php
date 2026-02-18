@extends('frontend.home')
@section('title', 'Home | ' . ($website_setting->title ?? 'Nex Gen'))
@section('content')
<!-- Body main wrapper start -->
<div class="wrapper fixed-newslatter">
    
    <!-- Start Slider Area -->
    @include('frontend.layouts.pages.home.slider-section')
    <!-- End Slider Area -->
    <!-- Start Choose Area -->
    @include('frontend.layouts.pages.home.choose-section')
    <!-- End Choose Area -->
    @include('frontend.layouts.pages.home.about-section')
    <!-- Start Service Area -->
    @include('frontend.layouts.pages.home.services-section')
    <!-- End Service Area -->
    <!-- Start Funfact Area -->
    @include('frontend.layouts.pages.home.feature-section')
    <!-- End Funfact Area -->
    <!-- Start Special Packages Area -->
    @include('frontend.layouts.pages.home.serviceItem-section')
    <!-- End Special Packages Area -->
    <!-- Start Countdown Area -->
    <section class="countdown__area ptb-100 bg-2" data-black-overlay="7">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="count__down__inner text-center">
                        <h2>special tour in june, discover america for 100</h2>
                        <h4>customers with discount <span class="text-theme">40%</span></h4>

                        <div class="time-wrap ptb-50">
                            <div data-countdown="2020/01/01"></div>
                        </div>

                        <div class="count__down__btn">
                            <a class="rm__btn btn--transparent" href="book-the-tour.html">get tour</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End Countdown Area -->
    <!-- Start our Team Area -->
    @include('frontend.layouts.pages.home.team-section')
    <!-- End our Team Area -->
    <!-- Start Top Destination Area -->
    @include('frontend.layouts.pages.home.top-destination')
    <!-- End Top Destination Area -->
    <!-- Start Testimonial Area -->
    @include('frontend.layouts.pages.home.testimonial')
    <!-- End Testimonial Area -->
    <!-- Start Blog Area -->
    @include('frontend.layouts.pages.home.blog-section')
    <!-- End Blog Area -->
    <!-- Start Brand Area -->
   @include('frontend.layouts.pages.home.brand-section')
    <!-- End Contact Area -->



    <!-- Start Newsletter Letter -->
    <!-- <div class="newsletter__area bg-cat-2">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="newsletter__wrap">
                            <div class="newsletter__inner">
                                <h4>join the newsletter</h4>
                                <input type="email" placeholder="Enter your E-mail">
                                <div class="news__letter__btn">
                                    <a class="rm__btn btn--transparent" href="#">subcribes</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div> -->
    <!-- End Newsletter Letter -->
</div>
<!-- Body main wrapper end -->


@endsection

<!-- Owl Carousel JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>

<!-- Initialize Owl Carousel -->
<script>
$(document).ready(function(){
    $('.slider__container').owlCarousel({
        items: 1,              // show one slide at a time
        loop: true,            // infinite loop
        autoplay: true,        // auto slide
        autoplayTimeout: 5000, // 5 seconds per slide
        nav: true,             // next/prev arrows
        dots: true,            // dots below slider
        animateOut: 'fadeOut', // fade effect
        animateIn: 'fadeIn',
        navText: ['<', '>']    // optional custom arrows
    });
});
</script>

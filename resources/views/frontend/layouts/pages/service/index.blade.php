@extends('frontend.home')
@section('title', 'Service | ' . ($website_setting->title ?? 'Nex Gen'))
@section('content')
<!-- Start Bradcaump area -->
<div class="ht__bradcaump__area bg-5" data-black-overlay="7">
    <div class="ht__bradcaump__wrap">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="bradcaump__inner text-center">
                        <h2 class="bradcaump-title">Services</h2>
                        <nav class="bradcaump-inner">
                            <a class="breadcrumb-item" href="index.html">Home</a>
                            <span class="brd-separetor"><i class="zmdi zmdi-chevron-right"></i><i class="zmdi zmdi-chevron-right"></i></span>
                            <span class="breadcrumb-item active">Services</span>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Bradcaump area -->
<!-- Start Service Area -->
<section class="service__area ptb-100 bg-white">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="section__title text-center">
                    <h2 class="title__line">our <span class="text-theme">services</span></h2>
                    <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt utllaf </p>
                </div>
            </div>
        </div>
        <div class="service__wrap">
            <div class="row mt-50">
                <div class="col-xl-6 col-12">
                    <div class="service__inner">

                        @foreach ($services as $service)

                        <!-- Start Single Service -->
                        <div class="service">
                            <div class="service__icon">
                                <i class="flaticon-tool icon"></i>
                            </div>
                            <div class="service__details">
                                <h4><a href="#">{{ $service->service_title }}</a></h4>
                                <p>{!! $service->description !!}</p>
                            </div>
                        </div>
                        <!-- End Single Service -->
                        @endforeach

                    </div>
                </div>
                <div class="col-xl-6 col-12 service-images">
                    <img src="images/others/service/1.png" alt="service images">
                </div>
            </div>
        </div>
    </div>
    <div class="service__images service__feature_images">
        <img src="frontend/images/others/service/1.png" alt="service images">
    </div>
</section>
<!-- End Service Area -->
<!-- Start Funfact Area -->
<section class="funfact__area ptb-90 bg-1" data-black-overlay="6">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="funfact__wrap">
                    <!-- Start Single Fact -->
                    <div class="single__fact__flex">
                        <div class="fact__icon">
                            <i class="flaticon-shape icon"></i>
                        </div>
                        <div class="funfact__count__inner">
                            <div class="fact__count">
                                <span class="count">94604</span>
                            </div>
                        </div>
                        <div class="fact__title">
                            <h2>customers</h2>
                        </div>
                    </div>
                    <!-- End Single Fact -->
                    <!-- Start Single Fact -->
                    <div class="single__fact__flex">
                        <div class="fact__icon">
                            <i class="flaticon-island-with-palm-trees icon"></i>
                        </div>
                        <div class="funfact__count__inner">
                            <div class="fact__count">
                                <span class="count">1020</span>
                            </div>
                        </div>
                        <div class="fact__title">
                            <h2>destination</h2>
                        </div>
                    </div>
                    <!-- End Single Fact -->
                    <!-- Start Single Fact -->
                    <div class="single__fact__flex">
                        <div class="fact__icon">
                            <i class="flaticon-internet icon"></i>
                        </div>
                        <div class="funfact__count__inner">
                            <div class="fact__count">
                                <span class="count">25465</span>
                            </div>
                        </div>
                        <div class="fact__title">
                            <h2>tours</h2>
                        </div>
                    </div>
                    <!-- End Single Fact -->
                    <!-- Start Single Fact -->
                    <div class="single__fact__flex">
                        <div class="fact__icon">
                            <i class="flaticon-business-man icon"></i>
                        </div>
                        <div class="funfact__count__inner">
                            <div class="fact__count">
                                <span class="count">15</span>
                            </div>
                        </div>
                        <div class="fact__title">
                            <h2>tour types</h2>
                        </div>
                    </div>
                    <!-- End Single Fact -->
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
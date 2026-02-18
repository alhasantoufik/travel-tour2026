<style>
    .bg-6 {
    padding-top: 10px;
   
}
</style>
@extends('frontend.home')
@section('title', 'About Us | ' . ($website_setting->title ?? 'Nex Gen'))
@section('content')
<!-- Start Bradcaump area -->
<div class="ht__bradcaump__area bg-5" data-black-overlay="7">
    <div class="ht__bradcaump__wrap">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="bradcaump__inner text-center">
                        <h2 class="bradcaump-title">About US</h2>
                        <nav class="bradcaump-inner">
                            <a class="breadcrumb-item" href="index.html">Home</a>
                            <span class="brd-separetor"><i class="zmdi zmdi-chevron-right"></i><i class="zmdi zmdi-chevron-right"></i></span>
                            <span class="breadcrumb-item active">About US</span>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Bradcaump area -->
<!-- Start About Area -->
<section class="htc__about__area bg-6">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-12">
                <div class="htc__about__details pt-100 pb-70">
                    <div class="htc__about__inner">
                        <h2>{{ $about->about_title }}</h2>
                        <p>{!! $about->description !!}</p>
                    </div>
                    <!-- <div class="about__sig">
                                <img src="frontend/images/others/about/2.png" alt="images">
                            </div> -->
                </div>
            </div>
            <div class="col-lg-6 col-12">
                <div class="about__images">
                    <img src="{{ asset($about->image) }}" alt="about images">
                </div>
            </div>
        </div>
    </div>
</section>
<!-- End About Area -->
<!-- Start Our Service area -->
<section class="our__service__area pt-100 bg-white">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-12">
                <!-- Start Our Service -->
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
                <!-- End Our Service -->
            </div>
            <div class="col-lg-6 col-12 sm-mt-30 xs--mt--40">
                <!-- Start Tab Menu -->
                <ul class="view-mode nav" role="tablist">
                    <li class="nav-item"><button class="nav-link active" data-bs-target="#about" role="tab" data-bs-toggle="tab">About Us</button></li>
                    <li class="nav-item"><button class="nav-link" data-bs-target="#mission" role="tab" data-bs-toggle="tab">our mission</button></li>
                    <li class="nav-item"><button class="nav-link" data-bs-target="#vision" role="tab" data-bs-toggle="tab">our vision</button></li>
                </ul>
                <!-- End Tab Menu -->
                <div class="row">
                    <div class="col-12">


                        <!-- Start Tab Content -->
                        <div class="htc__tab__content tab-content">
                            <!-- Start Single Content -->
                            <div role="tabpanel" id="about" class="single__tab__content tab-pane fade show active bg-cat-1">
                                <div class="tab__content__inner">
                                    <h2>{{ $about->about_sub_title }}</h2>
                                    <p>{!! $about->description !!}</p>
                                    <ul class="tab__list">
                                        <li><a href="#"><i class="zmdi zmdi-long-arrow-right"></i>Tempor incididunt ut labore et dolore magna aliqua</a></li>
                                        <li><a href="#"><i class="zmdi zmdi-long-arrow-right"></i>Ullamco laboris nisi ut aliquiexea commodo</a></li>
                                        <li><a href="#"><i class="zmdi zmdi-long-arrow-right"></i>Tempor incididunt ut labore et dolore magna aliqua</a></li>
                                        <li><a href="#"><i class="zmdi zmdi-long-arrow-right"></i>quis nostrud exercitation ullamco laboris</a></li>
                                        <li><a href="#"><i class="zmdi zmdi-long-arrow-right"></i>Consectetur adipisicing elit</a></li>
                                    </ul>
                                </div>
                            </div>
                            <!-- End Single Content -->
                            <!-- Start Single Content -->
                            <div role="tabpanel" id="mission" class="single__tab__content tab-pane fade bg-cat-1">
                                <div class="tab__content__inner">
                                    <h2>hotel booking</h2>
                                    <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed dhynblo eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enbgvhnim adg minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquiexea commodo consequat. Duis aute irure doloramet</p>
                                    <ul class="tab__list">
                                        <li><a href="#"><i class="zmdi zmdi-long-arrow-right"></i>Tempor incididunt ut labore et dolore magna aliqua</a></li>
                                        <li><a href="#"><i class="zmdi zmdi-long-arrow-right"></i>Ullamco laboris nisi ut aliquiexea commodo</a></li>
                                        <li><a href="#"><i class="zmdi zmdi-long-arrow-right"></i>Tempor incididunt ut labore et dolore magna aliqua</a></li>
                                        <li><a href="#"><i class="zmdi zmdi-long-arrow-right"></i>quis nostrud exercitation ullamco laboris</a></li>
                                        <li><a href="#"><i class="zmdi zmdi-long-arrow-right"></i>Consectetur adipisicing elit</a></li>
                                    </ul>
                                </div>
                            </div>
                            <!-- End Single Content -->
                            <!-- Start Single Content -->
                            <div role="tabpanel" id="vision" class="single__tab__content tab-pane fade bg-cat-1">
                                <div class="tab__content__inner">
                                    <h2>hotel booking</h2>
                                    <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed dhynblo eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enbgvhnim adg minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquiexea commodo consequat. Duis aute irure doloramet</p>
                                    <ul class="tab__list">
                                        <li><a href="#"><i class="zmdi zmdi-long-arrow-right"></i>Tempor incididunt ut labore et dolore magna aliqua</a></li>
                                        <li><a href="#"><i class="zmdi zmdi-long-arrow-right"></i>Ullamco laboris nisi ut aliquiexea commodo</a></li>
                                        <li><a href="#"><i class="zmdi zmdi-long-arrow-right"></i>Tempor incididunt ut labore et dolore magna aliqua</a></li>
                                        <li><a href="#"><i class="zmdi zmdi-long-arrow-right"></i>quis nostrud exercitation ullamco laboris</a></li>
                                        <li><a href="#"><i class="zmdi zmdi-long-arrow-right"></i>Consectetur adipisicing elit</a></li>
                                    </ul>
                                </div>
                            </div>
                            <!-- End Single Content -->
                        </div>
                        <!-- End Tab Content -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- End Our Service area -->
<!-- Start Brand Area -->
<div class="brand__area pb-100 bg-white">
    <div class="container">
      
    </div>
</div>
<!-- End Brand Area -->
@endsection
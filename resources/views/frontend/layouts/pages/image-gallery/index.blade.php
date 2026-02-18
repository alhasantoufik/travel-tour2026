@extends('frontend.home')
@section('title', 'Image Gallery | ' . ($website_setting->title ?? 'Nex Gen'))
@section('content')
<div class="ht__bradcaump__area bg-5" data-black-overlay="7">
    <div class="ht__bradcaump__wrap">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="bradcaump__inner text-center">
                        <h2 class="bradcaump-title">Image Gallery</h2>
                        <nav class="bradcaump-inner">
                            <a class="breadcrumb-item" href="index.html">Home</a>
                            <span class="brd-separetor"><i class="zmdi zmdi-chevron-right"></i><i class="zmdi zmdi-chevron-right"></i></span>
                            <span class="breadcrumb-item active">Image Gallery</span>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Bradcaump area -->
<!-- Start Gallery Area -->
<section class="gallery__area ptb-100 bg-white">
    <div class="container">   
        <!-- <div class="row mb-30">
                    <div class="col-12 text-center">
                        <ul id="htc__filters" class="htc__port__filter__nav">
                            <li data-filter="*" class="is-checked">All</li>
                            <li data-filter=".webdesign">Web</li>
                            <li data-filter=".photography">Photography</li>
                            <li data-filter=".html">html</li>
                            <li data-filter=".jomla">jomla</li>
                            <li data-filter=".wordpress">Wordpress</li>
                        </ul>
                    </div>
                </div> -->
        <!-- End Our Section Title area -->
        <div class="htc__portfolio__container ">
            <div class="row mt-20">
                <!-- Start Single Gallery -->
                @foreach ($imageGalleries as $images )


                <div class="col-lg-3 col-md-4 col-12 pro__item webdesign jomla">
                    <div class="portfolio">
                        <div class="portfolio__inner">
                            <div class="htc__hover__fornt">
                                <img src="{{ $images->image }}" alt="portfolio images">
                            </div>
                            <div class="htc__hover__information">
                                <div class="htc__hover__action">
                                    <a href="{{ $images->image }}" data-lightbox="tfportimg" data-title="{{ $images->title }}"><i class="zmdi zmdi-zoom-in"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                @endforeach
                <!-- End Single Gallery -->

            </div>
        </div>
    </div>
</section>
<!-- End Gallery Area -->

@endsection
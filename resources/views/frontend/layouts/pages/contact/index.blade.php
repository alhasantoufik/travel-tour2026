@extends('frontend.home')
@section('title', 'Contact Us | ' . ($website_setting->title ?? 'Nex Gen'))
@section('content')
<!-- Start Bradcaump area -->
<div class="ht__bradcaump__area bg-5" data-black-overlay="7">
    <div class="ht__bradcaump__wrap">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="bradcaump__inner text-center">
                        <h2 class="bradcaump-title">Contact Us</h2>
                        <nav class="bradcaump-inner">
                            <a class="breadcrumb-item" href="index.html">Home</a>
                            <span class="brd-separetor"><i class="zmdi zmdi-chevron-right"></i><i class="zmdi zmdi-chevron-right"></i></span>
                            <span class="breadcrumb-item active">Contact Us</span>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Bradcaump area -->
<!-- Start Contact Form Area -->
<div class="conntact__from bg-white ptb-100">
    <div class="container">
        <div class="contact__form__wrap">
            <div class="row">
                <div class="col-lg-6 col-12">
                    <div class="contact__img">
                        <img src="frontend/images/others/contact/1.jpg" alt="contact iamges">
                    </div>
                </div>
                <div class="col-lg-6 col-12">
                    <div class="contact-form-wrap bg-cat-3">
                        <h2 class="contact__title">contact <span class="text-theme">form</span></h2>
                        <form id="contact-form" action="{{ route('sendus.store') }}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="single-contact-form">
                                <div class="contact-box">
                                    <input type="text" name="name" placeholder="Your Name*">
                                    <input type="number" name="phone" placeholder="Phone*">
                                </div>
                            </div>
                            <div class="single-contact-form">
                                <div class="contact-box subject">
                                    <input type="text" name="address" placeholder="Address*">
                                </div>
                            </div>
                            <div class="single-contact-form">
                                <div class="contact-box message">
                                    <textarea name="message" placeholder="Type Your Massage..."></textarea>
                                </div>
                            </div>
                            <div class="contact-btn">
                                <button type="submit" class="htc__contact__btn">SEND MESSAGE</button>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Contact Form Area -->

<!-- Start Map Area -->
<div class="map-contacts">
    <div id="googleMap" style="width: 100%; height: 400px;">
        <!-- Dynamic Google Map Embed -->
        <iframe
            src="{{ $locations->location_url }}"
            width="100%"
            height="100%"
            style="border:0;"
            allowfullscreen=""
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade">
        </iframe>
    </div>
</div>
<!-- End Map Area -->


@endsection
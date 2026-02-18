<section class="testimonial__area ptb-100 bg-3" data-black-overlay="7">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="testimonial__outer">
                    <div class="testimonial__carousel__active owl-carousel owl-theme">

                        @foreach ($reviews as $review)


                        <!-- Start Single Testimonial Area -->
                        <div class="testimoaial__wrap">
                            <div class="testimonial__inner text-center">
                                <div class="tesimoaial__thumb">
                                    <img src="{{ asset($review->image) }}" alt="testimonial images">
                                </div>
                                <div class="testimoaial__details">
                                    <p>{{ $review->review }}</p>
                                    <h4><a href="#">{{ $review->name }}</a></h4>
                                    <h6>{{ $review->address }}</h6>
                                </div>
                            </div>
                        </div>
                        <!-- End Single Testimonial Area -->

                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
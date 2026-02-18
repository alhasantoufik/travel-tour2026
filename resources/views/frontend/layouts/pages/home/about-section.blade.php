    <!-- Start Welcome Area -->
    <section class="welcome__area bg-gray">
        <div class="welcome__images">
            <div class="info-bg" style="background-image: url('{{ asset($about->image) }}')"></div>
        </div>
        <div class="container">
            <div class="row">
                <div class="col-lg-6 offset-lg-6">
                    <div class="welcome__inner">
                        <h2 class="title__line">{{ $about->about_title }}</h2>
                        <p>{!! $about->description !!}</p>
                        <ul class="social__icon social--bg--color">
                            <a href="{{ route('about') }}" class="btn-orange">View More</a>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End Welcome Area -->

    <style>
        .btn-orange {
    display: inline-block;
    background-color: #FFB300;
    color: #fff;
    padding: 10px 25px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: 600;
    transition: 0.3s ease;
}

.btn-orange:hover {
    background-color: #e66d00;
    color: #fff;
}

    </style>
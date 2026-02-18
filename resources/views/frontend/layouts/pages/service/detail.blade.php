<style>
/* Hero Image */
.tour__hero {
    position: relative;
    margin-bottom: 30px;
}

.tour__hero img {
    width: 100%;
    height: 480px;
    object-fit: cover;
    border-radius: 12px;
    box-shadow: 0 20px 40px rgba(0,0,0,.15);
}

.tour__badge {
    position: absolute;
    top: 20px;
    left: 20px;
    background: #ff5a5f;
    color: #fff;
    padding: 6px 14px;
    border-radius: 30px;
    font-size: 13px;
}

/* Content */
.tour__title {
    font-size: 34px;
    font-weight: 700;
    margin-bottom: 15px;
}

.tour__meta {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    font-size: 14px;
    color: #777;
    margin-bottom: 20px;
}

.tour__meta i {
    color: #ff5a5f;
    margin-right: 6px;
}

.tour__desc {
    font-size: 15px;
    line-height: 26px;
    margin-bottom: 25px;
    color: #555;
}

/* Highlights */
.tour__highlights h4 {
    margin-bottom: 12px;
}

.tour__highlights ul {
    list-style: none;
    padding: 0;
}

.tour__highlights li {
    margin-bottom: 10px;
    font-size: 15px;
}

.tour__highlights i {
    color: #28a745;
    margin-right: 8px;
}

/* Sidebar */
.tour__sidebar {
    background: #f9f9f9;
    padding: 30px;
    border-radius: 12px;
}

.price__box {
    text-align: center;
    margin-bottom: 30px;
}

.price__box h3 {
    font-size: 36px;
    color: #ff5a5f;
}

.price__box span {
    font-size: 14px;
    color: #777;
}

.related__tour h4 {
    margin-bottom: 15px;
}

.related__tour ul {
    list-style: none;
    padding: 0;
}

.related__tour li {
    margin-bottom: 10px;
}

.related__tour a {
    color: #333;
    transition: .3s;
}

.related__tour a:hover {
    color: #ff5a5f;
}

/* Responsive */
@media (max-width: 991px) {
    .tour__hero img {
        height: 320px;
    }
}

</style>
@extends('frontend.home')

@section('content')

<!-- Breadcrumb -->
<div class="ht__bradcaump__area bg-5" data-black-overlay="6">
    <div class="ht__bradcaump__wrap">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="bradcaump__inner text-center">
                        <h2 class="bradcaump-title">{{ $service->title }}</h2>
                        <nav class="bradcaump-inner">
                            <a class="breadcrumb-item" href="{{ route('home') }}">Home</a>
                            <span class="brd-separetor">
                                <i class="zmdi zmdi-chevron-right"></i>
                                <i class="zmdi zmdi-chevron-right"></i>
                            </span>
                            <span class="breadcrumb-item active">Tour Details</span>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tour Details -->
<section class="service__area service__details ptb-100 bg-white">
    <div class="container">
        <div class="row">

            <!-- Main Tour -->
            <div class="col-lg-8">

                <!-- Hero Image -->
                <div class="tour__hero">
                    <img src="{{ asset($service->image) }}" alt="{{ $service->title }}">

                    <div class="tour__badge">
                        <span>Popular Tour</span>
                    </div>
                </div>

                <!-- Tour Content -->
                <div class="tour__content">
                    <h2 class="tour__title">{{ $service->title }}</h2>

                    <div class="tour__meta">
                        <span><i class="zmdi zmdi-map"></i> Cox's Bazar, Bangladesh</span>
                        <span><i class="zmdi zmdi-time"></i> 4 Days / 3 Nights</span>
                        <span><i class="zmdi zmdi-account"></i> Max 12 People</span>
                    </div>

                    <p class="tour__desc">
                        Experience an unforgettable journey filled with breathtaking views,
                        luxury accommodation, guided sightseeing, and cultural exploration.
                        This tour is perfect for families, couples, and adventure seekers.
                    </p>

                    <!-- Highlights -->
                    <div class="tour__highlights">
                        <h4>Tour Highlights</h4>
                        <ul>
                            <li><i class="zmdi zmdi-check"></i> Beachside Resort Stay</li>
                            <li><i class="zmdi zmdi-check"></i> Professional Tour Guide</li>
                            <li><i class="zmdi zmdi-check"></i> Daily Breakfast Included</li>
                            <li><i class="zmdi zmdi-check"></i> Luxury Transport</li>
                        </ul>
                    </div>

                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <div class="tour__sidebar">

                    <div class="price__box">
                        <h3>$499 <span>/ Person</span></h3>
                        <p>Service ID: {{ $service->id }} → {{ $service->name }}</p>

                        <a href="{{ route('contact') }}" class="htc__btn btn--theme w-100">
                            Book This Tour
                        </a>
                    </div>

                    <div class="related__tour">
                        <h4>Other Tours</h4>
                        <ul>
                            @foreach($services as $item)
                                <li>
                                    <a href="{{ route('service-detail', $item->id) }}">
                                        {{ $item->title }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>

@endsection

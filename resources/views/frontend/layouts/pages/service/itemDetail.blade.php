<style>
/* Custom Google Font Import (Optional but Recommended) */
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap');

body {
    font-family: 'Poppins', sans-serif;
    color: #333;
}

/* Hero Image Enhancement */
.tour__hero {
    position: relative;
    overflow: hidden;
    border-radius: 16px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.1);
    transition: transform 0.4s ease;
}

.tour__hero:hover {
    transform: translateY(-5px);
}

.tour__hero img {
    width: 100%;
    height: 500px;
    object-fit: cover;
    transition: transform 0.6s ease;
}

.tour__hero:hover img {
    transform: scale(1.05);
}

.tour__badge {
    position: absolute;
    top: 25px;
    left: 25px;
    background: linear-gradient(135deg, #ff5a5f 0%, #d4145a 100%);
    color: #fff;
    padding: 8px 18px;
    border-radius: 50px;
    font-size: 14px;
    font-weight: 600;
    box-shadow: 0 4px 15px rgba(255, 90, 95, 0.4);
    z-index: 2;
}

/* Typography & Content */
.tour__title {
    font-size: 40px;
    font-weight: 800;
    color: #1a1a1a;
    margin-top: 30px;
    margin-bottom: 20px;
    letter-spacing: -0.5px;
}

.tour__meta {
    background: #fdf2f2;
    padding: 12px 20px;
    border-radius: 8px;
    display: inline-flex;
    align-items: center;
    gap: 15px;
}

.tour__meta span {
    font-weight: 600;
    color: #ff5a5f;
}

.tour__desc {
    font-size: 16px;
    line-height: 1.8;
    color: #5a5a5a;
    margin-top: 25px;
}

/* Sidebar Styling (Floating Card Look) */
.tour__sidebar {
    position: sticky;
    top: 20px;
    background: #ffffff;
    padding: 35px;
    border-radius: 20px;
    border: 1px solid #eee;
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
}

.price__box {
    border-bottom: 2px dashed #eee;
    padding-bottom: 25px;
    margin-bottom: 25px;
}

.price__box h3 {
    font-size: 32px;
    color: #2d2d2d;
    font-weight: 800;
}

.price__box h3 span {
    font-size: 16px;
    color: #888;
    font-weight: 400;
}

/* Booking Button Animation */
.htc__btn.btn--theme {
    background: #ff5a5f;
    color: #fff;
    text-transform: uppercase;
    font-weight: 700;
    letter-spacing: 1px;
    padding: 15px;
    border-radius: 10px;
    display: block;
    text-align: center;
    transition: all 0.3s ease;
    border: none;
    box-shadow: 0 5px 15px rgba(255, 90, 95, 0.3);
}

.htc__btn.btn--theme:hover {
    background: #e04a4f;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(255, 90, 95, 0.4);
}

/* Related Tours List */
.related__tour h4 {
    font-size: 20px;
    font-weight: 700;
    margin-bottom: 20px;
}

.related__tour ul li {
    padding: 12px 0;
    border-bottom: 1px solid #f1f1f1;
}

.related__tour ul li:last-child {
    border-bottom: none;
}

.related__tour a {
    display: flex;
    align-items: center;
    font-weight: 500;
    color: #444;
    text-decoration: none;
}

.related__tour a::before {
    content: '→';
    margin-right: 10px;
    color: #ff5a5f;
    transition: margin 0.3s;
}

.related__tour a:hover {
    color: #ff5a5f;
}

.related__tour a:hover::before {
    margin-right: 15px;
}

/* Responsive Adjustments */
@media (max-width: 768px) {
    .tour__title { font-size: 28px; }
    .tour__hero img { height: 300px; }
    .tour__sidebar { margin-top: 40px; }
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
                        
                        <span><i class="zmdi zmdi-time"></i>{{ $service->duration }}</span>
                        
                    </div>

                    <p class="tour__desc">
                       {!! $service->description !!}
                    </p>

                    <!-- Highlights -->
                   

                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <div class="tour__sidebar">

                    <div class="price__box">
                        <h3>BDT. {{ $service->amount }} <span>/ Person</span></h3>
                        <!-- <p>Service ID: {{ $service->id }} → {{ $service->name }}</p> -->

                        <a href="{{ route('contact') }}" class="htc__btn btn--theme w-100">
                            Contact for Book
                        </a>
                    </div>

                    <div class="related__tour">
                        <h4>Other Tours</h4>
                        <ul>
                            @foreach($services as $item)
                                <li>
                                    <a href="{{ route('serviceItem-detail', $item->id) }}">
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

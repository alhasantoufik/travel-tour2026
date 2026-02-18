<style>
    html {
        scroll-behavior: smooth;
    }

.single-page-banner-content h1 {
    margin-bottom: 10px;
margin-top:70px
}

.single-page-banner-content ul {
    display: flex;

    list-style: none;
    padding: 0;
    margin: 0;
}
</style>

<!-- Start Page Banner Area -->
<div class="page-banner-area pt-100">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <div class="single-page-banner-content">
                    <h1>Products</h1>
                    <ul class="breadcrumb justify-content-center">
                        <li>
                            <a href="{{ route('home') }}">Home</a>
                        </li>
                        <li>Products</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Page Banner Area -->

<!-- Tab Content -->
<div class="tab-content portfolio-page-area container" id="portfolioTabContent">
   

            <div class="row g-3" style="padding-top: 10px;">
                @forelse($serviceItems as $serviceItem)
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <div class="single-portfolio-item">

                            <div class="portfolio-img">
                                <a href="{{ route('contact') }}">
                                    <img src="{{ asset($serviceItem->image) }}"
                                         alt="image"
                                         class="img-fluid" />
                                </a>
                            </div>

                            <div class="portfolio-content">
                                <p>{{ $serviceItem->service->service_title }}</p>
                                <h2 style="font-size:18px;">
                                    {{ $serviceItem->title }}
                                </h2>

                                <a href="{{ route('shop.detail', $serviceItem->id) }}"
                                   class="learn-more">
                                    {{ $serviceItem->button_name }}
                                    <i class="flaticon-next"></i>
                                </a>
                            </div>

                        </div>
                    </div>
                @empty
                    <p class="text-center">No services item in this category.</p>
                @endforelse
            </div>

        </div>

</div>


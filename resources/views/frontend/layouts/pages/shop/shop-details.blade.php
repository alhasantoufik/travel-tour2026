<div class="page-banner-area pt-100">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <div class="single-page-banner-content">
                    <h1>Products Details</h1>
                    <ul class="breadcrumb justify-content-center">
                        <li>
                            <a href="{{ route('home') }}">Home</a>
                        </li>
                        <li>Products Details</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<section class="product-details-area pt-100 pb-70">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 col-md-12">
                <div class="product-details-image">
                    <img src="{{ asset($shop->image) }}" alt="Product Name" class="img-fluid rounded shadow-sm">
                </div>
            </div>

            <div class="col-lg-6 col-md-12">
                <div class="product-details-desc">
                    <h2 class="mb-3">{{ $shop->title }}</h2>

                    <p class="description mb-4">
                        Protein Resource Product
                    </p>

                </div>
            </div>
        </div>
    </div>
</section>

<style>
    /* Choto kichu CSS alignment fix korar jonno */
    .product-details-area {
        padding-top: 80px;
        padding-bottom: 80px;
    }
    .product-details-image img {
        width: 70%;
        height: 50%;
        object-fit: cover;
    }
    .breadcrumb li {
        margin: 0 5px;
    }
    .breadcrumb li::after {
        content: "/";
        margin-left: 10px;
        color: #ccc;
    }
    .breadcrumb li:last-child::after {
        content: "";
    }
</style>
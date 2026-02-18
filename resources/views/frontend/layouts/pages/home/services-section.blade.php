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
                            <!-- Start Single Service -->
                            @foreach ($serviceCategoryies as $service)
                            <div class="service">
                                <div class="service__icon">
                                    <i class="icon">
                                        <img src="{{ asset($service->image ) }}" alt="Telephone">
                                    </i>

                                </div>
                                <div class="service__details">
                                    <h4><a href="#">{{ $service->service_title }}</a></h4>
                                    <p>{!! $service->description !!}</p>
                                </div>
                            </div>
                            @endforeach
                            <!-- End Single Service -->
                        </div>
                    </div>
                    <div class="col-xl-6 col-12">
                        <img src="frontend/images/others/service/1.png" style="width: 100%; height:auto;" alt="service images">
                    </div>
                </div>
            </div>
        </div>
    </section>
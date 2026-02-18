 <section class="top__distination__area bg-white pb-100">
        <div class="container">
            <!-- Start Our Section Title area -->
            <div class="row">
                <div class="col-12">
                    <div class="section__title text-center">
                        <h2 class="title__line">Top <span class="text-theme">Destination</span></h2>
                        <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt utllaf </p>
                    </div>
                </div>
            </div>
            <!-- End Our Section Title area -->
            <div class="top__distination__wrap">
    <div class="row mt-50">
        <!-- Start Loop -->
        @foreach ($top_destination as $top)
            <div class="col-lg-4 col-md-6 col-12 mb-4">
                <div class="top__distanation__inner">
                    <div class="distanation">
                        <div class="distanation__thumb bg-theme">
                            <img src="{{ asset($top->image) }}" alt="distanation images" class="img-fluid" style="border-radius:6px; width:400px; height:300px;">
                        </div>
                        <div class="distanation__details mt-2">
                            <h4>{{ $top->country }}</h4>
                            <h6>{{ $top->city }}</h6>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
        <!-- End Loop -->
    </div>
</div>

        </div>
    </section>
    <section class="team__area bg-white pt-100 pb-70">
        <div class="container">
            <!-- Start Our Section Title area -->
            <div class="row">
                <div class="co-12">
                    <div class="section__title text-center">
                        <h2 class="title__line">meet <span class="text-theme">the guys</span></h2>
                        <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt utllaf </p>
                    </div>
                </div>
            </div>
            <!-- End Our Section Title area -->
            <div class="team__wrap ">
                <div class="row mt-50 xs--mt--20">

                    <!-- Start Single Team -->
                    @foreach ($teams as $item)

                    <div class="col-lg-4 col-md-6 col-12">
                        <div class="team">
                            <div class="team__thumb bg-theme">
                                <img src="{{ asset($item->image) }}" style="height:300px; width: 400px;"  alt="team images">
                            </div>
                            <div class="team__details">
                                <div class="team__details__inner">
                                    <h4><a href="#">{{ $item->name }}</a></h4>
                                    <h6>{{ $item->position }}</h6>
                                    <ul class="social__icon icon--position--center">
                                        <li><a href="https://www.linkedin.com/"><i class="zmdi zmdi-facebook"></i></a></li>
                                        <li><a href="https://www.pinterest.com/"><i class="zmdi zmdi-youtube"></i></a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    @endforeach
                    <!-- End Single Team -->

                </div>
            </div>
        </div>
    </section>
  <section class="special__package ptb-100 bg-white">
      <div class="container">
          <!-- Start Our Section Title area -->
          <div class="row">
              <div class="col-12">
                  <div class="section__title text-center">
                      <h2 class="title__line">SPECIAL <span class="text-theme">PACKAGES</span></h2>
                      <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt utllaf </p>
                  </div>
              </div>
          </div>
          <!-- End Our Section Title area -->
          <div class="special__package__container ">
              <div class="row mt-10">
                  <!-- Start Single Packages -->
                  @foreach ($serviceItems as $item )

                  <div class="col-lg-4 col-md-6 col-12">
                      <div class="packages">
                          <div class="package__thumb">
                              <img
                                  src="{{ asset($item->image) }}"
                                  alt="packages images"
                                  style="width: 370px; height: 300px; object-fit: cover; display: inline-block;">

                              <div class="packages__hover__info">
                                  <div class="package__hover__inner">
                                      <h4><a href="#">{{ $item->title }}</a></h4>
                                      <h6><i class="zmdi zmdi-alarm"></i>{{ $item->duration }}</h6>
                                      <p>

                                          {!! \Illuminate\Support\Str::limit(strip_tags($item->description), 95, '...') !!}

                                      </p>
                                      <div class="package--rating--btn">
                                          <ul class="rating">
                                              <li><i class="zmdi zmdi-star"></i></li>
                                              <li><i class="zmdi zmdi-star"></i></li>
                                              <li><i class="zmdi zmdi-star"></i></li>
                                              <li><i class="zmdi zmdi-star"></i></li>
                                              <li><i class="zmdi zmdi-star"></i></li>
                                          </ul>
                                          <div class="packages__btn">
                                              <a class="view__btn" href="{{ route('serviceItem-detail', $item->id) }}">view more</a>
                                          </div>
                                      </div>
                                  </div>
                              </div>
                          </div>
                          <div class="package__details">
                              <div class="package__details__inner">
                                  <p>Offer Available</p>
                                  <p class="packg__prize">BDT. {{ $item->amount }}</p>
                              </div>
                          </div>
                      </div>
                  </div>
                  @endforeach
                  <!-- End Single Packages -->
              </div>
          </div>
      </div>
  </section>
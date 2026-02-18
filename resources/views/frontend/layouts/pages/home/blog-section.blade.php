  <section class="blog__area ptb-100 bg-white">
      <div class="container">
          <!-- Start Our Section Title area -->
          <div class="row">
              <div class="col-12">
                  <div class="section__title text-center">
                      <h2 class="title__line">latest <span class="text-theme">post</span></h2>
                      <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt utllaf </p>
                  </div>
              </div>
          </div>
          <!-- End Our Section Title area -->
          <div class="bolg__wrap">
              <div class="row mt-50">
                  @foreach ($blogs->take(2) as $blog)


                  <!-- Start Single Blog -->
                  <div class="col-md-6 col-12">
                      <div class="blog">
                          <div class="blog__thumb">
                              <img src="frontend/images/blog/blog-img/3.jpg" alt="blog images">
                          </div>
                          <div class="blog__hover__information">
                              <div class="blog__hover__inner">
                                  <p class="time"><i class="zmdi zmdi-time"></i>{{ $blog->created_at }}</p>
                                  <h2><a href="#">{{ $blog->title }}</a></h2>
                                  <p>{{ \Illuminate\Support\Str::limit(strip_tags($blog->blog_content), 100, '...') }}</p>

                                  <ul class="blog__like__comment">
                                      <li><i class="zmdi zmdi-favorite"></i>20 Likes</li>
                                      <li><i class="zmdi zmdi-comments"></i>02 Comments</li>
                                  </ul>
                                  <div class="blog__btn">
                                      <a class="read__more__btn" href="blog-details.html">read more</a>
                                  </div>
                              </div>
                          </div>
                      </div>
                  </div>
                  <!-- End Single Blog -->
                  @endforeach

              </div>
          </div>
      </div>
  </section>
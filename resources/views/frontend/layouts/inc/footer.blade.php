  @php
  use App\Models\ImageGallery;
   $imageGalleries      = ImageGallery::latest()->take(6)->get();
  @endphp
  
  <!-- Start Footer Area -->
  <footer class="footer__area bg-4">
      <div class="footer__top ptb-70" data-black-overlay="8">
          <div class="container">
              <div class="footer__wrap">
                  <div class="row mb-n40">
                      <!-- Start Single Footer -->
                      <div class="col-lg-4 col-md-6 col-12 mb-40">
                          <div class="footer__wedget">
                              <div class="footer__logo">
                                  <a href="#">
                                      <img src="{{ asset($website_setting->website_logo) }}" alt="logo">
                                  </a>
                              </div>
                              <p class="footer__dtl">{{ $website_setting->footer_content }}</p>
                              <ul class="footer__social__icon">
                                  <li><a href="{{ $websiteIcons->facebook_url }}"><i class="zmdi zmdi-facebook"></i></a></li>
                                  <li><a href="{{ $websiteIcons->youtube_url }}"><i class="zmdi zmdi-youtube"></i></a></li>

                              </ul>
                          </div>
                      </div>
                      <!-- End Single Footer -->
                      <!-- Start Single Footer -->
                      <div class="col-lg-4 col-md-6 col-12 mb-40">
                          <div class="footer__wedget">
                              <div class="footer__inner">
                                  <h2 class="footer__title">Important Links</h2>

                                  <ul class="footer_links">
                                      <li><a href="{{ route('home') }}">Home</a></li>
                                      <li><a href="{{ route('about') }}">About</a></li>


                                      <li><a href="{{ route('image-gallery') }}">Image Gallery</a></li>
                                      <li><a href="{{ route('video-gallery') }}">Video Gallery</a></li>



                                      <li><a href="{{ route('blog') }}">Blog</a></li>
                                      <li><a href="{{ route('contact') }}">Contact</a></li>
                                  </ul>
                              </div>
                          </div>
                      </div>

                      <!-- End Single Footer -->
                      <!-- Start Single Footer -->
                      <div class="col-lg-4 col-md-6 col-12 mb-40">
                          <div class="footer__wedget sm--mt--40">
                              <div class="footer__inner">
                                  <h2 class="footer__title">Gallery</h2>

                                  <div class="footer-gallery">
                                      @foreach($imageGalleries as $key => $gallery)
                                      <div class="gallery-item">
                                          <img src="{{ asset($gallery->image) }}"
                                              alt="Gallery Image"
                                              data-bs-toggle="modal"
                                              data-bs-target="#galleryModal"
                                              onclick="showImage('{{ asset($gallery->image) }}')">
                                      </div>
                                      @endforeach
                                  </div>

                              </div>
                          </div>
                      </div>


                      <!-- End Single Footer -->
                  </div>
              </div>
          </div>
      </div>
      <div class="copyright__arera" data-black-overlay="9">
    <div class="container">
        <div class="row text-center text-md-start">
            <div class="col-12 col-md-4">
                <div class="copyright__inner">
                    <div class="copyright__text">
                        <p>
                            All Rights Reserved By
                            <a href="{{ $website_setting->web_address }}">
                                {{ $website_setting->website_title }}
                            </a>
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="copyright__inner">
                    <div class="copyright__text">
                        <!-- You can add something here -->
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="copyright__inner">
                    <div class="copyright__text">
                        <p>
                            Developed By
                            <a href="https://freelanceit.com/">
                                Freelance iT
                            </a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

  </footer>

  <!-- Gallery Modal -->
<div class="modal fade" id="galleryModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-dark">
            <div class="modal-body text-center p-2">
                <img id="modalImage" src="" class="img-fluid rounded">
            </div>
        </div>
    </div>
</div>

  <!-- End Footer Area -->

<style>
    .footer-gallery {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 6px;
}

.gallery-item img {
    width: 100%;
    height: 70px;
    object-fit: cover;
    border-radius: 5px;
    cursor: pointer;
    transition: 0.3s;
}

.gallery-item img:hover {
    transform: scale(1.05);
}

</style>
  <style>
      .footer_links {
          list-style: none;
          padding: 0;
          margin: 0;
      }

      .footer_links li {
          margin-bottom: 8px;
      }

      .footer_links a,
      .footer_links span {
          color: #ffffff;
          font-size: 14px;
          cursor: pointer;
      }

      .footer_links a:hover {
          color: #00A1E5;
          /* highlight color */
      }

      .footer_links .sub_links {
          list-style: none;
          padding-left: 15px;
          margin-top: 6px;
      }

      .footer_links .sub_links li {
          margin-bottom: 5px;
      }
  </style>
  <style>
    @media (max-width: 767px) {
    .copyright__inner {
        height: auto;
        padding: 5px 0;
    }
}

  </style>

  <script>
    function showImage(src) {
        document.getElementById('modalImage').src = src;
    }
</script>

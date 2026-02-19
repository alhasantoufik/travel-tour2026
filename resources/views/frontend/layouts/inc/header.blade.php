        <!-- Start Header Style -->
        <header id="header" class="header">
            <div id="sticky-header-with-topbar" class="container-fluid d-none d-md-block sticky__header">
                <div class="row">

                    <div class="col-lg-12 col-12">
                        <div class="header__top">
                            <div class="header__top__left">
                                @php
                                $phone = preg_replace('/\s+/', '', $websiteSettings->phone);
                                @endphp
                                <p>
                                    <span class="text-theme">Contact:</span>
                                    <a href="tel:{{ $phone }}">
                                        {{ $websiteSettings->phone }}
                                    </a>
                                </p>
                            </div>
                            <div class="header__top__right">
                                <ul class="social__icon icon--position">
                                    <li><a href="{{ $websiteIcons->facebook_url }}"><i class="zmdi zmdi-facebook"></i></a></li>
                                    <li><a href="{{ $websiteIcons->youtube_url }}"><i class="zmdi zmdi-youtube"></i></a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="header__bottom">
                            <div class="mainmenu__area">
                                <div class="menu__wrapper">
                                    <!-- Logo -->
                                    <div class="logo">
                                        <a href="{{ route('home') }}">
                                            <img src="{{ asset($websiteSettings->website_logo) }}" alt="logo">
                                        </a>
                                    </div>

                                    <!-- Menu -->
                                    <nav class="mainmenu__nav">
                                        <ul class="main__menu">
                                            <li><a href="{{ route('home') }}">Home</a></li>
                                            <li><a href="{{ route('about') }}">About</a></li>

                                            <li class="drop">
                                                <a href="{{ route('service') }}">Service</a>
                                                <ul class="dropdown">
                                                    @foreach($services as $service)
                                                    <li>
                                                        <a href="{{ route('service-detail', $service->id) }}">
                                                            {{ $service->service_title }}
                                                        </a>
                                                    </li>
                                                    @endforeach
                                                </ul>
                                            </li>

                                            <li class="drop">
                                                <a href="#">Gallery</a>
                                                <ul class="dropdown">
                                                    <li><a href="{{ route('image-gallery') }}">Image Gallery</a></li>
                                                    <li><a href="{{ route('video-gallery') }}">Video Gallery</a></li>
                                                </ul>
                                            </li>

                                            <li><a href="{{ route('blog') }}">Blog</a></li>
                                            <li><a href="{{ route('contact') }}">Contact</a></li>
                                            <li><a href="{{ route('currency.index') }}">Currency</a></li>
                                            <li><a href="{{ route('payment.method') }}">Payment Method</a></li>
                                        </ul>
                                    </nav>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Mobile-menu-area start -->
            <div class="mobile-menu-area d-block d-md-none">
                <div class="fluid-container mobile-menu-container">
                    <div class="mobile-logo"><a href="index.html"><img src="{{ asset($websiteSettings->website_logo) }}" alt="Mobile logo"></a></div>
                    <div class="mobile-menu clearfix">
                        <nav id="mobile_dropdown">
                            <ul>
                                <li><a href="{{ route('home') }}">Home</a></li>
                                <li><a href="{{ route('about') }}">About</a></li>
                                <li><a href="{{ route('about') }}">Services</a></li>
                                <li><a href="about-us.html">Gallery</a>
                                    <ul class="dropdown">
                                        <li><a href="{{ route('image-gallery') }}">Image Gallery</a></li>
                                        <li><a href="{{ route('video-gallery') }}">Video Gallery</a></li>
                                    </ul>
                                </li>
                                <li><a href="{{ route('blog') }}">Blog</a></li>
                                <li><a href="{{ route('contact') }}">Contact</a></li>
                                <li><a href="{{ route('currency.index') }}">Currency</a></li>
                                <li><a href="{{ route('payment.method') }}">Payment Method</a></li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
            <!-- Mobile-menu-area End -->
        </header>
        <!-- End Header Style -->

        <style>
            .menu__wrapper {
                padding-top: 0px;
                padding-bottom: 0px;
                display: flex;
                align-items: center;
                justify-content: space-between;
                position: relative;
            }

            .logo {
                flex: 0 0 auto;
                margin-top: 0px;
            }

            .mainmenu__nav {
                flex: 1;
                display: flex;
                justify-content: center;
            }

            .main__menu {
                display: flex;
                gap: 20px;
                list-style: none;
                margin: 0;
                padding: 0;
            }
        </style>

        <style>
            .logo {
                height: 60px;
                line-height: 40px;
                padding-top: 10px;
                padding-left: 150px;
            }
        </style>
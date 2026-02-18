@extends('frontend.home')
@section('content')

<!-- Start Bradcaump area -->
<div class="ht__bradcaump__area bg-5" data-black-overlay="7">
    <div class="ht__bradcaump__wrap">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="bradcaump__inner text-center">
                        <h2 class="bradcaump-title">Blog Details</h2>
                        <nav class="bradcaump-inner">
                            <a class="breadcrumb-item" href="{{ route('home') }}">Home</a>
                            <span class="brd-separetor"><i class="zmdi zmdi-chevron-right"></i><i class="zmdi zmdi-chevron-right"></i></span>
                            <span class="breadcrumb-item active">{{ $blog->title }}</span>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Bradcaump area -->

<!-- Start Blog Details -->
<section class="our__blog__details ptb-100 bg-white">
    <div class="container">
        <div class="row flex-column-reverse flex-lg-row">
            <div class="col-xl-3 col-lg-4 col-12">
                <div class="blog-right-sidebar">


                    <!-- Recent Posts -->
                    <div class="blog-right-sidebar-top mb-60">
                        <h3 class="leave-comment-text">Recent Posts</h3>
                        <ul class="recent-post-list">
                            @foreach($blogs as $recent)
                            <li class="recent-post-item">
                                <a href="{{ route('blog-detail', $recent->id) }}" class="recent-post-link">

                                    <div class="recent-post-img">
                                        <img src="{{ asset($recent->image) }}" alt="{{ $recent->title }}">
                                    </div>

                                    <div class="recent-post-content">
                                        <h6>
                                            {{ \Illuminate\Support\Str::limit($recent->title, 50) }}
                                        </h6>
                                        <span>
                                            {{ $recent->created_at->format('d M. Y') }}
                                        </span>
                                    </div>

                                </a>
                            </li>
                            @endforeach
                        </ul>
                    </div>

                </div>
            </div>

            <div class="col-xl-9 col-lg-8 col-12">
                <div class="row">

                    <!-- Blog Details -->
                    <div class="col-12">
                        <div class="blog-part mb-60 blog-res">
                            <div class="blog-img">
                                <a href="#">
                                    <img src="{{ asset($blog->image) }}" alt="{{ $blog->title }}">
                                </a>
                            </div>
                            <div class="blog-info">
                                <div class="blog-meta">
                                    <span>
                                        <i class="zmdi zmdi-calendar"></i>
                                        {{ $blog->created_at->format('d F, Y') }}
                                    </span>

                                </div>
                                <h3>{{ $blog->title }}</h3>
                                <p>{!! $blog->blog_content !!}</p>
                            </div>
                        </div>
                    </div>
                    <!-- End Blog Details -->

                </div>
            </div>
        </div>
    </div>
</section>
<!-- End Blog Details -->

@endsection
<style>
    .recent-post-list {
        padding: 0;
        margin: 0;
        list-style: none;
    }

    .recent-post-item {
        margin-bottom: 15px;
    }

    .recent-post-link {
        display: flex;
        align-items: center;
        text-decoration: none;
    }

    .recent-post-img {
        width: 70px;
        height: 70px;
        flex-shrink: 0;
        overflow: hidden;
        margin-right: 12px;
    }

    .recent-post-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 5px;
    }

    .recent-post-content h6 {
        font-size: 14px;
        margin: 0;
        color: #222;
    }

    .recent-post-content span {
        font-size: 12px;
        color: #777;
    }
</style>
@extends('frontend.home')
@section('title', 'Video Gallery | ' . ($website_setting->title ?? 'Nex Gen'))
@section('content')

<!-- Bradcaump Area -->
<div class="ht__bradcaump__area bg-5" data-black-overlay="7">
    <div class="ht__bradcaump__wrap">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="bradcaump__inner text-center">
                        <h2 class="bradcaump-title">Video Gallery</h2>
                        <nav class="bradcaump-inner">
                            <a class="breadcrumb-item" href="{{ url('/') }}">Home</a>
                            <span class="brd-separetor">
                                <i class="zmdi zmdi-chevron-right"></i>
                                <i class="zmdi zmdi-chevron-right"></i>
                            </span>
                            <span class="breadcrumb-item active">Video Gallery</span>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Gallery Area -->
<section class="gallery__area ptb-100 bg-white">
    <div class="container">

        <div class="row mt-30">

            @foreach ($videoGalleries as $videos)
            @php
            preg_match('/embed\/([^\?]+)/', $videos->video_url, $matches);
            $videoId = $matches[1] ?? null;
            @endphp

            <div class="col-lg-3 col-md-4 col-12 mb-4">
                <div class="video-card">

                    <div class="video-thumb">
                        @if($videoId)
                        <img src="https://img.youtube.com/vi/{{ $videoId }}/hqdefault.jpg"
                            alt="video thumbnail">
                        @endif
                        <span class="play-btn">
                            <i class="zmdi zmdi-play"></i>
                        </span>
                    </div>

                    <a href="javascript:void(0)"
                        class="video-btn"
                        data-video="{{ $videos->video_url }}"></a>

                </div>
            </div>
            @endforeach

        </div>
    </div>
</section>

<!-- Video Modal -->
<div class="modal fade video-modal" id="videoModal">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content video-modal-content">
            <div class="modal-body p-0">
                <div class="video-wrapper">
                    <iframe id="videoFrame"
                        src=""
                        width="760"
                        height="515"
                        allow="autoplay; encrypted-media"
                        allowfullscreen>
                    </iframe>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection


{{-- JS --}}
<script src="{{ asset('frontend/js/vendor/jquery-1.12.4.min.js') }}"></script>
<script src="{{ asset('frontend/js/bootstrap.min.js') }}"></script>

<style>
    /* ================= VIDEO CARD ================= */
.video-thumb {
    position: relative;
    cursor: pointer;
}

.video-thumb img {
    width: 100%;
    border-radius: 6px;
}

.play-btn {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 64px;
    height: 64px;
    background: rgba(0, 0, 0, 0.65);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 32px;
    transition: 0.3s;
}

.video-thumb:hover .play-btn {
    transform: translate(-50%, -50%) scale(1.15);
}

/* ================= VIDEO MODAL ================= */
/* Desktop: modal centered, slightly bigger than iframe */
.video-modal .modal-dialog {
    max-width: 800px; /* window width almost iframe + padding */

    margin: auto;
}

.video-modal-content {
    background: #000 !important;
    border: none !important;
    border-radius: 0 !important;
    box-shadow: none !important;
}

/* Remove Bootstrap white padding */
.video-modal .modal-body {
    padding: 0 !important;
}

/* Force iframe fixed size on desktop */
.video-wrapper iframe {
    width: 760px;
    height: 515px;
    border: none;
}

/* Ensure modal itself has no white */
.video-modal,
.video-modal .modal-dialog,
.video-modal .modal-content {
    background: transparent !important;
}

/* Black backdrop */
.modal-backdrop {
    background-color: #000 !important;
    opacity: 0.85 !important;
}

.modal-backdrop.show {
    opacity: 0.85 !important;
}

/* ================= MOBILE RESPONSIVE ================= */
@media (max-width: 768px) {
    .video-modal .modal-dialog {
        max-width: 100%;
        margin: 0;
    }

    .video-wrapper iframe {
        width: 100% !important;
        height: auto !important;
    }
}

</style>

<script>
    $(document).ready(function() {

        $('.video-card').on('click', function() {
            let videoUrl = $(this).find('.video-btn').data('video');
            $('#videoFrame').attr('src', videoUrl + '?autoplay=1');
            $('#videoModal').modal('show');
        });

        $('#videoModal').on('hidden.bs.modal', function() {
            $('#videoFrame').attr('src', '');
        });

    });
</script>
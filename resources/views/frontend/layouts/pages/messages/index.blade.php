
<style>
/* ===============================
   Section Title (Messages)
================================ */
.messages-title {
    font-size: 42px;
    font-weight: 700;
    text-align: center;
    margin-bottom: 40px;
    position: relative;
}

.messages-title::after {
    content: "";
    width: 70px;
    height: 3px;
    background: #0d6efd;
    display: block;
    margin: 12px auto 0;
}

/* ===============================
   Card Styling
================================ */
.custom-msg-card {
    padding: 35px 30px;
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 5px 25px rgba(0, 0, 0, 0.05);
    height: 100%;
}

/* Section vertical center */
.testimonial-three-area .row {
    display: flex;
    align-items: center;
}

/* ===============================
   Message Description
================================ */
.msg-description {
    text-align: justify;
    min-height: 110px;
    font-size: 15px;
    line-height: 1.6;
    margin: 0 0 15px 0;
}

/* ===============================
   Leader Info Layout
================================ */
.anthony-item {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-top: -5px;
}

.leader-img {
    width: 80px !important;
    height: 80px !important;
    border-radius: 50% !important;
    object-fit: cover;
}

.leader-details h3 {
    font-size: 20px;
    margin-bottom: 2px !important;
}

.leader-designation {
    margin-bottom: 4px !important;
    font-size: 14px;
    color: #666;
}

/* ===============================
   Signature
================================ */
.signature-box {
    margin-top: 2px;
    display: flex;
    justify-content: flex-end;
}

.signature-box img {
    width: 110px !important;
    height: auto !important;
    border-radius: 0 !important;
    display: block !important;
}
</style>

<!-- ===============================
        HTML
================================ -->
<div class="testimonial-three-area pt-100 pb-100">
    <div class="container">
        <div class="row">

            <!-- Chairman -->
            <div class="col-lg-6">
                <div class="testimonial-three-card custom-msg-card">
                    <div class="section-title section-title-left">
                        <span class="top-title top-title-three">
                            <i class="flaticon-flash"></i> OUR LEADERSHIP
                        </span>
                        <h3>Message From Chairmen</h3>
                    </div>

                    <div class="testimonial-three-slider owl-carousel owl-theme">
                        @foreach ($chairMessage as $msg)
                        <div class="testimonial-three-slider-content">

                            <p class="msg-description">
                                "{!! strip_tags($msg->msg_description) !!}"
                            </p>

                            <div class="anthony-item">
                                <img src="{{ asset($msg->image) }}" class="leader-img" alt="Chairman">
                                <div class="leader-details">
                                    <h3>{{ $msg->name }}</h3>
                                    <p class="leader-designation">{{ $msg->designation }}</p>
                                </div>
                            </div>

                            @if ($msg->signature)
                            <div class="signature-box">
                                <img src="{{ asset($msg->signature) }}" alt="Signature">
                            </div>
                            @endif

                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Managing Director -->
            <div class="col-lg-6">
                <div class="testimonial-three-card custom-msg-card">
                    <div class="section-title section-title-left">
                        <span class="top-title top-title-three">
                            <i class="flaticon-flash"></i> MANAGEMENT
                        </span>
                        <h3>Message From MD</h3>
                    </div>

                    <div class="testimonial-three-slider owl-carousel owl-theme">
                        @foreach ($mdMessage as $msg)
                        <div class="testimonial-three-slider-content">

                            <p class="msg-description">
                                "{!! strip_tags($msg->msg_description) !!}"
                            </p>

                            <div class="anthony-item">
                                <img src="{{ asset($msg->image) }}" class="leader-img" alt="Managing Director">
                                <div class="leader-details">
                                    <h3>{{ $msg->name }}</h3>
                                    <p class="leader-designation">{{ $msg->designation }}</p>
                                </div>
                            </div>

                            @if ($msg->signature)
                            <div class="signature-box">
                                <img src="{{ asset($msg->signature) }}" alt="Signature">
                            </div>
                            @endif

                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- ===============================
        JS
================================ -->
<script>
$(document).ready(function () {

    $('.testimonial-three-slider').each(function () {

        let count = $(this).find('.testimonial-three-slider-content').length;

        if (count > 1) {
            $(this).owlCarousel({
                loop: true,
                items: 1,
                margin: 30,
                nav: false,
                dots: true,
                autoplay: true,
                autoplayTimeout: 5000,
                smartSpeed: 1000,
                autoplayHoverPause: true,
                animateOut: 'fadeOut'
            });
        }

    });

});
</script>

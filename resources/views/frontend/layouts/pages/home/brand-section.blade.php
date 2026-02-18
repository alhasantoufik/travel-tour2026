<div class="brand__area pb-100 bg-white">
    <div class="brand__marquee">
        <ul class="brand__list">
            @foreach ($brands as $brand)
                <li><a href="#"><img src="{{ asset($brand->image) }}" alt="brand image"></a></li>
            @endforeach
            {{-- Duplicate brands for seamless infinite scroll --}}
            @foreach ($brands as $brand)
                <li><a href="#"><img src="{{ asset($brand->image) }}" alt="brand image"></a></li>
            @endforeach
        </ul>
    </div>
</div>

<style>
.brand__marquee {
    overflow: hidden;
    position: relative;
    background: #fff;
}

.brand__list {
    display: flex;
    width: max-content; /* make the list take full width */
    animation: scroll-left 20s linear infinite; /* adjust speed here */
    list-style: none;
    padding: 0;
    margin: 0;
}

.brand__list li {
    flex: 0 0 auto;
    margin: 0 30px; /* space between brand images */
}

.brand__list img {
    display: block;
    height: 60px; /* adjust brand image size */
}

/* Scroll animation */
@keyframes scroll-left {
    0% {
        transform: translateX(0);
    }
    100% {
        transform: translateX(-50%); /* move left by half, since we duplicated */
    }
}
</style>

 <!-- End Brand Area -->
 <!-- Start Contact Area -->
 <div class="contact__address bg-white">
     <div class="container">
         <div class="contact__wrap">
             <div class="row align-items-stretch mb-n30">
                 <!-- Start Single Address -->
                 <div class="col-lg-4 col-md-6 col-12 mb-30">
                     <div class="contact bg-cat-1 ">
                         <div class="address__icon">
                             <i class="zmdi zmdi-pin"></i>
                         </div>
                         <div class="address__details">
                             <p>Your address goes here</p>
                         </div>
                     </div>
                 </div>
                 <!-- End Single Address -->
                 <!-- Start Single Address -->
                 <div class="col-lg-4 col-md-6 col-12 mb-30">
                     <div class="contact bg-cat-1">
                         <div class="address__icon">
                             <i class="zmdi zmdi-email"></i>
                         </div>
                         <div class="address__details">
                             <p><a href="mailto:www.yourmail.com">www.yourmail.com</a></p>
                             <p><a href="mailto:www.yourmail.com">www.yourmail.com</a></p>
                         </div>
                     </div>
                 </div>
                 <!-- End Single Address -->
                 <!-- Start Single Address -->
                 <div class="col-lg-4 col-md-6 col-12 mb-30">
                     <div class="contact bg-cat-1">
                         <div class="address__icon">
                             <i class="zmdi zmdi-phone"></i>
                         </div>
                         <div class="address__details">
                             <p><a href="phone:0123456789">0123456789</a></p>
                             <p><a href="phone:0123456789">0123456789</a></p>
                         </div>
                     </div>
                 </div>
                 <!-- End Single Address -->
             </div>
         </div>
     </div>
 </div>
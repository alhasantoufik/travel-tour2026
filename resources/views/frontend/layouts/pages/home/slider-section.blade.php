<style>
   .slider__container {
    position: relative;
    overflow: hidden;
}

.slide {
    position: absolute;
    width: 100%;
    height: 100%;
    top: 0;
    left: 0;
    opacity: 0;
    animation: fadeSlider 20s infinite;
}

.slide:nth-child(1) { animation-delay: 0s; }
.slide:nth-child(2) { animation-delay: 4s; }
.slide:nth-child(3) { animation-delay: 8s; }
.slide:nth-child(4) { animation-delay: 12s; }
.slide:nth-child(5) { animation-delay: 16s; }

@keyframes fadeSlider {
    0% { opacity: 0; }
    5% { opacity: 1; }
    20% { opacity: 1; }
    25% { opacity: 0; }
    100% { opacity: 0; }
}

</style>
<div class="slider__container slider__full--screen slider__position--relative">
    <!-- Start Single Slide -->
    <!-- Slide 1 -->
    @foreach($sliders as $slider)
    <div class="slide slider__bg htc__slider__animation--center"
        style="background-image: url('{{ asset($slider->image) }}');">

        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="slide__align--center">
                        <div class="slider__inner">
                            <h2>{{ $slider->slider_title }}</h2>
                            <h1>{{ $slider->slider_sub_title }}</h1>

                            <div class="slider__btn">
                                <a class="rm__btn btn--transparent" href="#">
                                    {{ $slider->contact_us_btn ?? 'View Tours' }}
                                </a>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
    @endforeach

    <!-- End Single Slide -->
    <!-- End Slider Area -->
    <!-- Start Select Option -->
    <div class="select__option__wrap">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="select__option__inner">
                        <div class="single__option">
                            <input type="text" placeholder="tour name">
                        </div>
                        <!-- Start Single option -->
                        <div class="single__option">
                            <select>
                                <option>tour typr</option>
                                <option>tour typr</option>
                                <option>tour typr</option>
                                <option>tour typr</option>
                            </select>
                        </div>
                        <!-- End Single option -->
                        <!-- Start Single option -->
                        <div class="single__option">
                            <select>
                                <option>destination</option>
                                <option>destination</option>
                                <option>destination</option>
                                <option>destination</option>
                            </select>
                        </div>
                        <!-- End Single option -->
                        <!-- Start Single option -->
                        <div class="single__option">
                            <select>
                                <option>month</option>
                                <option>janu</option>
                                <option>feb</option>
                                <option>march</option>
                            </select>
                        </div>
                        <!-- End Single option -->
                        <!-- Start Single option -->
                        <div class="single__option">
                            <a class="btn__search" href="#">search tours</a>
                        </div>
                        <!-- End Single option -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
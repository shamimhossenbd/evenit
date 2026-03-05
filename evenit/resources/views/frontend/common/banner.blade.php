<section>
    <div class="container">
        <div class="pbmit-element-miconheading-style-1">
            <div class="swiper-slider" data-arrows="false" data-autoplay="false" data-columns="1" data-dots="true"
                data-effect="slide" data-margin="30">
                <div class="swiper-wrapper">
                     @foreach($sliders as $slider)
                    <div class="swiper-slide">

                        <!-- Slide1 -->
                        <article class="pbmit-miconheading-style-1">
                            <div class="pbmit-ihbox pbmit-ihbox-style-1">
                                <div class="pbmit-ihbox-box d-flex align-items-center">
                                    <div class="pbmit-ihbox-icon">
                                        <div class="pbmit-ihbox-icon-wrapper">
                                      <i class="{{ $slider->icon }}"></i>
                                        </div>
                                    </div>
                                    <div class="pbmit-ihbox-contents">
                                        <h2 class="pbmit-element-title">{{ $slider->title }}</h2>
                                    </div>
                                    <div class="pbmit-ihbox-overlay">
                                        <div class="pbmit-ihbox-icon">
                                            <div class="pbmit-ihbox-icon-wrapper">
                                                <i class="{{ $slider->icon }}"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </article>

                    </div>
                    @endforeach


                </div>
            </div>
        </div>
    </div>
</section>

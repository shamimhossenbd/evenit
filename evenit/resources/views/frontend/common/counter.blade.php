<section class="section-xt pbmit-bg-color-blackish">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="pbmit-heading-subheading text-global mb-0 pt-2">
                    <h4 class="pbmit-subtitle">NUMBERS SPEAK</h4>
                </div>
            </div>
            <div class="col-md-6">
                <div class="pbmit-heading-subheading text-white">
                    <h2 class="pbmit-title">{{ $aboutData->about_title }}</h2>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-3">
                <div class="pbminfotech-ele-fid-style-1 ">
                    <div class="pbmit-fld-contents">
                        <div class="pbmit-sbox-icon-wrapper"><i class="fas fa-star"></i></div>
                        <div class="pbmit-fld-wrap">
                            <h4 class="pbmit-fid-inner">
                                <span class="pbmit-number-rotate numinate" data-after-style="" data-after=""
                                    data-appear-animation="animateDigits" data-before-style="" data-before=""
                                    data-from="0" data-interval="5" data-to="{{ $aboutData->project_completed_number }}">{{ $aboutData->project_completed_number }}</span>
                                <span class="pbmit-fid"></span>
                            </h4>
                            <div class="pbmit-fid-contents">
                                <div class="pbmit-fid-title"><span>{{ $aboutData->project_completed }}<br>Last 5 Years</span></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="pbminfotech-ele-fid-style-1 ">
                    <div class="pbmit-fld-contents">
                        <div class="pbmit-sbox-icon-wrapper"><i class="fas fa-star"></i></div>
                        <div class="pbmit-fld-wrap">
                            <h4 class="pbmit-fid-inner">
                                <span class="pbmit-number-rotate numinate" data-after-style="" data-after=""
                                    data-appear-animation="animateDigits" data-before-style="" data-before=""
                                    data-from="0" data-interval="5" data-to="{{ $aboutData->team_member_number }}">{{ $aboutData->team_member_number }}</span>
                                <span class="pbmit-fid"></span>
                            </h4>
                            <div class="pbmit-fid-contents">
                                <div class="pbmit-fid-title"><span>{{ $aboutData->team_member }}</span></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="pbminfotech-ele-fid-style-1 ">
                    <div class="pbmit-fld-contents">
                        <div class="pbmit-sbox-icon-wrapper"><i class="fas fa-star"></i></div>
                        <div class="pbmit-fld-wrap">
                            <h4 class="pbmit-fid-inner">
                                <span class="pbmit-number-rotate numinate" data-after-style="" data-after=""
                                    data-appear-animation="animateDigits" data-before-style="" data-before=""
                                    data-from="0" data-interval="5" data-to="{{ $aboutData->clients_worldwide_number }}">{{ $aboutData->clients_worldwide_number }}</span>
                                <span class="pbmit-fid"></span>
                            </h4>
                            <div class="pbmit-fid-contents">
                                <div class="pbmit-fid-title"><span>{{ $aboutData->clients_worldwide }}</span></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="pbminfotech-ele-fid-style-1 ">
                    <div class="pbmit-fld-contents">
                        <div class="pbmit-sbox-icon-wrapper"><i class="fas fa-star"></i></div>
                        <div class="pbmit-fld-wrap">
                            <h4 class="pbmit-fid-inner">
                                <span class="pbmit-number-rotate numinate" data-after-style="" data-after=""
                                    data-appear-animation="animateDigits" data-before-style="" data-before=""
                                    data-from="0" data-interval="5" data-to="{{ $aboutData->winning_universal_number}}">{{ $aboutData->winning_universal_number }}</span>
                                <span class="pbmit-fid"></span>
                            </h4>
                            <div class="pbmit-fid-contents">
                                <div class="pbmit-fid-title"><span>{{ $aboutData->winning_universal }}</span></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="static-box-one">
            <div class="pbmit-static-box-style-1-dots"></div>
            <div class="swiper-slider pbmit-client-light" data-arrows="false" data-autoplay="false" data-columns="1"
                data-dots-class="pbmit-static-box-style-1-dots" data-dots="true" data-effect="slide" data-margin="30">
                <div class="swiper-wrapper">
                    @foreach ($aboutAll as $item)


                    <div class="swiper-slide">
                        <!-- Slide1 -->
                        <article class="pbmit-ele pbmit-ele-static-box pbmit-static-box-style-1">
                            <div class="pbmit-imgbox">
                                <img alt="Design Product "
                                    src="{{ asset($item->slider_img) }}">
                            </div>
                            <div class="pbmit-contentbox">
                                <div class="pbminfotech-box-title">
                                    <h4>{{ $item->slider_title }} </h4>
                                </div>
                                <div class="pbminfotech-static-box-desc">
                                    {!!$item->description !!}
                                    <ul>
                                        <li>{{ $item->subtitle1 }}</li>
                                        <li>{{ $item->subtitle2}}</li>
                                        <li>{{ $item->subtitle3}}</li>
                                        <li>{{ $item->subtitle4}}</li>
                                    </ul>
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

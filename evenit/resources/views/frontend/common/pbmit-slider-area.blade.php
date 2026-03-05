<ul class="pbmit-social-links">
    <li class="pbmit-social-li pbmit-social-facebook">
        <a href="{{ $footerBottomData->facebook_link }}" target="_blank">
            <span><i class="pbmit-base-icon-facebook-squared"></i></span>
        </a>
    </li>
    <li class="pbmit-social-li pbmit-social-twitter">
        <a href="{{ $footerBottomData->twitter_link }}" target="_blank">
            <span><i class="pbmit-base-icon-twitter"></i></span>
        </a>
    </li>
    <li class="pbmit-social-li pbmit-social-instagram">
        <a href="{{ $footerBottomData->instagram_link }}" target="_blank">
            <span><i class="pbmit-base-icon-instagram"></i></span>
        </a>
    </li>
    <li class="pbmit-social-li pbmit-social-youtube">
        <a href="{{ $footerBottomData->youtube_link }}" target="_blank">
            <span><i class="pbmit-base-icon-youtube-play"></i></span>
        </a>
    </li>
</ul>


<div class="pbmit-slider-area">

    <!-- START Slider Demo 2 REVOLUTION SLIDER 6.5.20 -->
    <p class="rs-p-wp-fix"></p>
    <rs-module-wrap data-alias="slider-demo-2" data-source="gallery" id="rev_slider_2_1_wrapper"
        style="visibility:hidden;background:transparent;padding:0;margin:0px auto;margin-top:0;margin-bottom:0;">
        <rs-module data-version="6.5.20" id="rev_slider_2_1">
            <rs-slides>
                @foreach ($sliderData as $slide)
                    <rs-slide data-in="o:0;" data-key="rs-{{ $loop->index + 1 }}" data-out="a:false;"
                        data-title="{{ $slide->title }}" style="position: absolute;">
                        <img alt="{{ $slide->title }}" class="rev-slidebg tp-rs-img" data-bg="c:#f4f4f9;" data-no-retina
                            src="{{ asset('frontend/revolution/images/transparent.png') }}">
                        <!--
        --><rs-layer data-frame_0="x:100%;" data-frame_0_mask="u:t;" data-frame_1="st:1000;sp:1000;sR:1000;"
                            data-frame_1_mask="u:t;" data-frame_999="o:0;st:w;sR:7000;" data-rsp_ch="on"
                            data-text="w:normal;s:80,70,55,35;l:80,70,55,35;" data-type="text"
                            data-xy="xo:90px,74px,56px,60px;y:m;yo:-30px,-72px,-54px,-20px;"
                            id="slider-1-slide-1-layer-0" style="z-index:10;font-family:'Teko';">
                            {!! $slide->title !!}
                        </rs-layer><!--

        --><a class="rs-layer rev-button slider-btn-color rev-btn" data-border="bor:0px,25px,0px,0px;"
                            data-dim="minh:0px,none,none,none;" data-frame_0="y:100%;" data-frame_0_mask="u:t;"
                            data-frame_1="st:2340;sp:1200;sR:2340;" data-frame_1_mask="u:t;"
                            data-frame_999="o:0;st:w;sR:5460;" data-frame_hover="c:#000;bgc:#fff;bor:0px,25px,0px,0px;"
                            data-padding="t:4,5,3,4;r:50,42,40,35;l:50,42,40,35;" data-rsp_ch="on"
                            data-text="w:normal;s:18,18,14,18;l:60,55,50,45;ls:1px,0px,0px,0px;fw:300;"
                            data-type="button" data-xy="xo:90px,74px,56px,60px;y:m;yo:190px,110px,92px,60px;"
                            href="{{ route('about_us') }}" id="slider-1-slide-1-layer-1"
                            style="z-index:13;background-color:#fd0014;font-family:'Teko';text-transform:uppercase;"
                            target="_self"><span>View More</span>
                        </a><!--

        --><rs-layer data-basealign="slide" data-dim="w:1121px,933px,708px,436px;h:900px,749px,569px,351px;"
                            data-frame_999="o:0;st:w;sR:8700;" data-rsp_ch="on"
                            data-text="w:normal;s:20,16,12,7;l:0,20,15,9;" data-type="image"
                            data-xy="x:r;xo:-10px,-8px,0,0;" id="slider-1-slide-1-layer-4" style="z-index:8;"><img
                                alt="{{ $slide->title }}" class="tp-rs-img" data-no-retina height="900"
                                src="{{ asset($slide->image) }}" width="1121">
                        </rs-layer><!--

        --><rs-layer data-border="bor:50px,0,0,0px;" data-dim="w:520px,445px,338px,230px;h:535px,445px,338px,230px;"
                            data-frame_0="x:0,0,0,0px;y:0,0,0,0px;" data-frame_1="x:0,0,0,0px;y:0,0,0,0px;"
                            data-frame_999="o:0;st:w;sR:8700;" data-rsp_ch="on"
                            data-text="w:normal;s:20,16,12,7;l:0,20,15,9;" data-type="shape"
                            data-xy="xo:30px;y:m;yo:55px,0,0,0;" id="slider-1-slide-1-layer-5"
                            style="z-index:9;background-color:#111010;">
                        </rs-layer><!--

        --><rs-layer data-frame_0="x:100%;" data-frame_0_mask="u:t;" data-frame_1="st:1580;sp:1000;sR:1580;"
                            data-frame_1_mask="u:t;" data-frame_999="o:0;st:w;sR:6420;" data-rsp_ch="on"
                            data-text="w:normal;s:22,20,18,11;l:30,24,22,13;" data-type="text" data-vbility="t,t,t,f"
                            data-xy="xo:90px,74px,56px,34px;y:m;yo:100px,35px,28px,17px;" id="slider-1-slide-1-layer-6"
                            style="z-index:11;font-family:'Yantramanav'; ">
                            {!! $slide->description !!}
                        </rs-layer><!--
 --> </rs-slide>
                @endforeach


            </rs-slides>
            <rs-static-layers><!--
      --></rs-static-layers>
        </rs-module>
    </rs-module-wrap>
    <!-- END REVOLUTION SLIDER -->

</div>

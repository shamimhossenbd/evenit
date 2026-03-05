@extends('frontend.master')
@section('content')
    <!-- Title Bar -->
    <div class="pbmit-title-bar-wrapper"style="background-image: url({{ asset($service->service_image) }});">
        <div class="container">
            <div class="pbmit-title-bar-content">
                <div class="pbmit-title-bar-content-inner">
                    <div class="pbmit-tbar">
                        <div class="pbmit-tbar-inner container">
                            <h1 class="pbmit-tbar-title">{{ $service->title }}</h1>
                        </div>
                    </div>
                    <div class="pbmit-breadcrumb">
                        <div class="pbmit-breadcrumb-inner">
                            <span><a class="home" href="{{ route('home') }}"
                                    title=""><span>Home</span></a></span>
                            <span class="sep">
                                <i class="pbmit-base-icon-angle-double-right"></i>
                            </span>
                            <span><span class="post-root post post-post current-item">SERVICE DETAILS</span></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Title Bar End-->

    <!-- Page Content -->
    <div class="page-content">

        <!-- service Details -->
        <section class="service-details-section">
            <div class="container">
                <div class="row">
                    <div class="col-lg-3 service-left-col order-2 order-lg-1">
                        <aside class="service-sidebar">
                            <aside class="widget post-list">
                                <div class="all-post-list">
                                    <h2 class="widget-title">INDUSTREY SERVICES</h2>
                                    <ul>
                                        @foreach ($services as $data)
                                            <li class="{{ request()->route('slug') == $data->slug ? 'post-active' : '' }}">
                                                <a href="{{ route('services.details', $data->slug) }}">
                                                    {{ $data->title }}</a></li>
                                        @endforeach

                                    </ul>
                                </div>
                            </aside>
                            <aside class="widget post-list">
                                <div class="download">
                                    <div class="item-download">
                                        <a href="{{ $service->brochures_link }}" rel="noopener noreferrer" target="_blank">
                                            <i class="pbmit-base-icons pbmit-base-icon-pdf"></i> Download our Brochures
                                            <i class="pbmit-base-icons pbmit-rightpostn pbmit-base-icon-download"></i>
                                        </a>
                                    </div>
                                    <div class="item-download">
                                        <a href="{{ $service->company_details_link }}" rel="noopener noreferrer" target="_blank">
                                            <i class="pbmit-base-icons  pbmit-base-icon-doc-text-inv"></i> Our company
                                            details
                                            <i class="pbmit-base-icons pbmit-rightpostn pbmit-base-icon-download"></i>
                                        </a>
                                    </div>
                                </div>
                            </aside>
                            <aside class="widget single-service-contact">
                                <div class="textwidget">
                                    <div class="single-service-contact-inner">
                                        <h5>For a investor Inquiry</h5>
                                        <p>
                                            <img alt="image" class="img-fluid"
                                                src="{{ asset($service->service_manager_img) }}">
                                        </p>
                                        <h5 class="pbmit-service-title">{{ $service->name }}</h5>
                                        <p class="pbmit-service-position">{{ $service->designation }}</p>
                                        <ul>
                                            <li style="list-style-type: none;">
                                                <ul>
                                                    <li><i class="pbmit-base-icon-phone-volume-solid"></i> {{ $service->phone }}
                                                    </li>
                                                    <li><i class="pbmit-base-icon-mail-alt"></i>  {{ $service->email }}</li>
                                                </ul>
                                            </li>
                                        </ul>
                                        <div class="main-form">
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <input class="form-control" name="your-email"
                                                        placeholder="Your Email Address.." type="email">
                                                </div>
                                                <div class="col-sm-12">
                                                    <button class="pbmit-btn w-100" id="submit">
                                                        <span>Send Your Request</span>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </aside>
                        </aside>
                    </div>
                    <div class="col-lg-9 service-right-col order-1">
                        <div class="pbmit-service-single">
                            <img alt="{{ $service->title }}" class="img-fluid w-100" src="{{ asset($service->image) }}">
                        </div>
                        <div class="service-details">
                            <div class="pbmit-service-contant">
                                <h3 class="pbmit-title">Description for our service</h3>
                                <p>{!! $service->description !!}</p>
                            </div>
                            <div class="service-page-infobox">
                                <div class="row">
                                    @foreach ($service->multi_image as $item)
                                        <div class="col-md-6 mb-5">
                                            <img alt="image" class="img-fluid img-grid"
                                                src="{{ asset($item->photo_name) }}">
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            <div class="service-plan">
                                <h3 class="pbmit-title">{{ $service->faq_title }}</h3>
                                <P>{{ $service->faq_description }}</P>
                                <div class="accordion accordion-style-2" id="accordionExample">
                                    <div class="accordion accordion-style-2" id="accordionExample">
    @foreach ($service->faqs as $key => $faq)
        <div class="accordion-item">
            <h2 class="accordion-header" id="heading{{ $key }}">
                <button class="accordion-button {{ $key != 0 ? 'collapsed' : '' }}"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#collapse{{ $key }}"
                        aria-expanded="{{ $key == 0 ? 'true' : 'false' }}"
                        aria-controls="collapse{{ $key }}">
                    {{ $faq->question }}
                </button>
            </h2>

            <div id="collapse{{ $key }}"
                 class="accordion-collapse collapse {{ $key == 0 ? 'show' : '' }}"
                 aria-labelledby="heading{{ $key }}"
                 data-bs-parent="#accordionExample">
                <div class="accordion-body">
                    <div class="row">
                        <div class="col-md-7">
                            <p>{!! $faq->answer !!}</p>
                        </div>
                        <div class="col-md-5">
                            <img alt="" class="img-fluid"
                                 src="{{ asset($faq->image_path) }}">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>



                                    </div>
                                </div>
                            </div>
                            <div class="service-team">
                                <h3 class="pbmit-title">{{ $service->team_title }}</h3>
                                <p>{{ $service->team_description }}</p>
                                <div class="row">
                                    <div class="col-md-4">
                                        <article class="pbmit-team-style-2">
                                            <div class="pbminfotech-post-item">
                                                <div class="pbminfotech-team-image-box">
                                                    <div class="pbminfotech-box-social-links">
                                                        <ul class="pbmit-social-links pbmit-team-social-links">
                                                            <li class="pbmit-social-li pbmit-social-facebook">
                                                                <a href="#" target="_blank" title="Facebook">
                                                                    <span><i
                                                                            class="pbmit-base-icon-facebook-squared"></i></span>
                                                                </a>
                                                            </li>
                                                            <li class="pbmit-social-li pbmit-social-twitter">
                                                                <a href="#" target="_blank" title="Twitter">
                                                                    <span><i class="pbmit-base-icon-twitter"></i></span>
                                                                </a>
                                                            </li>
                                                            <li class="pbmit-social-li pbmit-social-youtube">
                                                                <a href="#" target="_blank" title="Youtube">
                                                                    <span><i
                                                                            class="pbmit-base-icon-youtube-play"></i></span>
                                                                </a>
                                                            </li>
                                                            <li class="pbmit-social-li pbmit-social-linkedin">
                                                                <a href="#" target="_blank" title="LinkedIn">
                                                                    <span><i
                                                                            class="pbmit-base-icon-linkedin-squared"></i></span>
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                    <div class="pbmit-featured-wrapper">
                                                        <img alt="" class="img-fluid"
                                                            src="{{ asset('frontend/images/team/team-img-03.jpg') }}">
                                                    </div>
                                                </div>
                                                <div class="pbminfotech-box-content">
                                                    <h5 class="pbmit-team-title">
                                                        <a href="team-member-details.html">Edward Smith</a>
                                                    </h5>
                                                    <div class="pbminfotech-box-team-position-wrap">
                                                        <div class="pbminfotech-box-team-position">CO-FOUNDER, CEO</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </article>
                                    </div>
                                    <div class="col-md-4">
                                        <article class="pbmit-team-style-2">
                                            <div class="pbminfotech-post-item">
                                                <div class="pbminfotech-team-image-box">
                                                    <div class="pbminfotech-box-social-links">
                                                        <ul class="pbmit-social-links pbmit-team-social-links">
                                                            <li class="pbmit-social-li pbmit-social-facebook">
                                                                <a href="#" target="_blank" title="Facebook">
                                                                    <span><i
                                                                            class="pbmit-base-icon-facebook-squared"></i></span>
                                                                </a>
                                                            </li>
                                                            <li class="pbmit-social-li pbmit-social-twitter">
                                                                <a href="#" target="_blank" title="Twitter">
                                                                    <span><i class="pbmit-base-icon-twitter"></i></span>
                                                                </a>
                                                            </li>
                                                            <li class="pbmit-social-li pbmit-social-youtube">
                                                                <a href="#" target="_blank" title="Youtube">
                                                                    <span><i
                                                                            class="pbmit-base-icon-youtube-play"></i></span>
                                                                </a>
                                                            </li>
                                                            <li class="pbmit-social-li pbmit-social-linkedin">
                                                                <a href="#" target="_blank" title="LinkedIn">
                                                                    <span><i
                                                                            class="pbmit-base-icon-linkedin-squared"></i></span>
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                    <div class="pbmit-featured-wrapper">
                                                        <img alt="" class="img-fluid"
                                                            src="{{ asset('frontend/images/team/team-img-02.jpg') }}">
                                                    </div>
                                                </div>
                                                <div class="pbminfotech-box-content">
                                                    <h5 class="pbmit-team-title">
                                                        <a href="team-member-details.html">Norton Berry</a>
                                                    </h5>
                                                    <div class="pbminfotech-box-team-position-wrap">
                                                        <div class="pbminfotech-box-team-position">SENIOR ADVISOR</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </article>
                                    </div>
                                    <div class="col-md-4">
                                        <article class="pbmit-team-style-2">
                                            <div class="pbminfotech-post-item">
                                                <div class="pbminfotech-team-image-box">
                                                    <div class="pbminfotech-box-social-links">
                                                        <ul class="pbmit-social-links pbmit-team-social-links">
                                                            <li class="pbmit-social-li pbmit-social-facebook">
                                                                <a href="#" target="_blank" title="Facebook">
                                                                    <span><i
                                                                            class="pbmit-base-icon-facebook-squared"></i></span>
                                                                </a>
                                                            </li>
                                                            <li class="pbmit-social-li pbmit-social-twitter">
                                                                <a href="#" target="_blank" title="Twitter">
                                                                    <span><i class="pbmit-base-icon-twitter"></i></span>
                                                                </a>
                                                            </li>
                                                            <li class="pbmit-social-li pbmit-social-youtube">
                                                                <a href="#" target="_blank" title="Youtube">
                                                                    <span><i
                                                                            class="pbmit-base-icon-youtube-play"></i></span>
                                                                </a>
                                                            </li>
                                                            <li class="pbmit-social-li pbmit-social-linkedin">
                                                                <a href="#" target="_blank" title="LinkedIn">
                                                                    <span><i
                                                                            class="pbmit-base-icon-linkedin-squared"></i></span>
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                    <div class="pbmit-featured-wrapper">
                                                        <img alt="" class="img-fluid"
                                                            src="{{ asset('frontend/images/team/team-img-01.jpg') }}">
                                                    </div>
                                                </div>
                                                <div class="pbminfotech-box-content">
                                                    <h5 class="pbmit-team-title">
                                                        <a href="team-member-details.html">Justin Novak</a>
                                                    </h5>
                                                    <div class="pbminfotech-box-team-position-wrap">
                                                        <div class="pbminfotech-box-team-position">Founder, CEO</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </article>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- service Details End -->

    </div>
    <!-- Page Content End -->
@endsection

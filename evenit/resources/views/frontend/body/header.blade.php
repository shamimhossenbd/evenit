<header class="site-header header-style-2">

    <div class="site-header-menu">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center justify-content-between header-content">
                            <div class="site-branding">
                                <span class="site-title">
                                    <a href="{{ route('home') }}">
                                        <img alt="Logo" class="logo-img"
                                            src="{{ asset($header->logo ?? 'upload/no_image.jpg') }}">
                                    </a>
                                </span>
                            </div>
                            <div class="site-navigations">
                                <nav class="main-menu navbar-expand-xl navbar-light">
                                    <div class="navbar-header">
                                        <!-- Toggle Button -->
                                        <button class="navbar-toggler" type="button">
                                            <i class="pbmit-base-icon-menu-1"></i>
                                        </button>
                                    </div>
                                    <div class="pbmit-mobile-menu-bg"></div>
                                    <div class="collapse navbar-collapse clearfix show" id="pbmit-menu">
                                        <div class="pbmit-menu-wrap">
                                            <span class="closepanel">
                                                <i class="pbmit-base-icon-cancel"></i>
                                            </span>
                                            <ul class="navigation clearfix">
                                                <li class="{{ request()->routeIs('home') ? 'active' : '' }}">
                                                    <a href="{{ route('home') }}">Home</a>

                                                </li>
                                                <li class="{{ request()->routeIs('about_us') ? 'active' : '' }}">
                                                    <a href="{{ route('about_us') }}">About Us</a>

                                                </li>
                                                <li class="{{ request()->routeIs('our_team') ? 'active' : '' }}">
                                                    <a href="{{ route('our_team') }}">Our Team</a>
                                                </li>
                                                <li class="{{ request()->routeIs('services') ? 'active' : '' }}">
                                                    <a href="{{ route('services') }}">Services</a>

                                                </li>
                                                <li class="{{ request()->routeIs('projects') ? 'active' : '' }}">
                                                    <a href="{{ route('projects') }}">Projects</a>

                                                </li>
                                                <li class="{{ request()->routeIs('blog') ? 'active' : '' }}">
                                                    <a href="{{ route('blog') }}">Blog</a>

                                                </li>
                                                <li class="{{ request()->routeIs('contact_us') ? 'active' : '' }}">
                                                    <a href="{{ route('contact_us') }}">Contact Us</a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </nav>
                            </div>
                        </div>
                        <div class="pbmit-right-side">
                            {{-- <div class="pbmit-header-search-btn">
										<a href="#">
											<i class="pbmit-base-icon-search-1"></i>
										</a>
									</div> --}}

                            <a class="pbmit-btn pbmit-btn-blackish" href="{{ route('contact_us') }}">
                                <span>Get a quote</span>
                            </a>
                            <div class="pbmit-header-button">
                                <a href="#">
                                    <span class="pbmit-header-button-text-1">+(88) {{ $header->phone }}</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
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
</header>

<!doctype html>
<html class="no-js" lang="en">

    <head>
        <meta charset="utf-8">
        <meta content="ie=edge" http-equiv="x-ua-compatible">
        <title>@yield('title')Explorer Hi-tech Engineering Pvt. Ltd.</title>
        <meta content="noindex, follow" name="robots">

         <meta name="description" content="@yield('meta_description', 'Explorer Hi-tech Engineering Pvt. Ltd.')">
          <meta name="csrf-token" content="{{ csrf_token() }}">

        <meta content="width=device-width, initial-scale=1, shrink-to-fit=no" name="viewport">
        <!-- Favicon -->
        <link href="{{ asset('frontend/images/fevicon.png') }}" rel="shortcut icon" type="image/x-icon">
        <!-- CSS
         ============================================ -->
        <!-- Bootstrap CSS -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
        <link href="{{ asset('frontend/css/bootstrap.min.css') }}" rel="stylesheet">
        <!-- Fontawesome -->
        <link href="{{ asset('frontend/css/font-awesome.css') }}" rel="stylesheet">
        <!-- Flaticon -->
        <link href="{{ asset('frontend/css/flaticon.css') }}" rel="stylesheet">
        <!-- Base Icons -->
        <link href="{{ asset('frontend/css/pbminfotech-base-icons.css') }}" rel="stylesheet">
        <!-- Swiper -->
        <link href="{{ asset('frontend/css/swiper.min.css') }}" rel="stylesheet">
        <!-- Magnific -->
        <link href="{{ asset('frontend/css/magnific-popup.css') }}" rel="stylesheet">
        <!-- Shortcode CSS -->
        <link href="{{ asset('frontend/css/shortcode.css') }}" rel="stylesheet">
        <!-- Base CSS -->
        <link href="{{ asset('frontend/css/base.css') }}" rel="stylesheet">
        <!-- Style CSS -->
        <link href="{{ asset('frontend/css/style.css') }}" rel="stylesheet">
        <!-- Responsive CSS -->
        <link href="{{ asset('frontend/css/responsive.css') }}" rel="stylesheet">
        <!-- REVOLUTION STYLE SHEETS -->
        <link href="{{ asset('frontend/revolution/rs6.css') }}" rel="stylesheet" type="text/css">
    </head>

    <body>

        <!-- page wrapper -->
        <div class="page-wrapper">

            <!-- Header Main Area -->
            @include('frontend.body.header')
            <!-- Header Main Area End Here -->

            <!-- Page Content -->
            <div class="page-content">
                @yield('content')




            </div>
            <!-- Page Content End -->

            <!-- footer -->
            @include('frontend.body.footer')
            <!-- footer End -->

        </div>
        <!-- page wrapper End -->

        <!-- Search Box Start Here -->
        <div class="pbmit-search-overlay">
            <div class="pbmit-icon-close"></div>
            <div class="pbmit-search-outer">
                <form class="pbmit-site-searchform">
                    <input class="form-control field searchform-s" name="s" placeholder="Search …" type="search">
                    <button type="submit">
                        <i class="pbmit-base-icon-search-1"></i>
                    </button>
                </form>
            </div>
        </div>
        <!-- Search Box End Here -->

        <!-- JS
         ============================================ -->
        <!-- jQuery JS -->
        <script src="{{ asset('frontend/js/jquery.min.js') }}"></script>
        <!-- Popper JS -->
        <script src="{{ asset('frontend/js/popper.min.js') }}"></script>
        <!-- Bootstrap JS -->
        <script src="{{ asset('frontend/js/bootstrap.min.js') }}"></script>
        <!-- jquery Waypoints JS -->
        <script src="{{ asset('frontend/js/jquery.waypoints.min.js') }}"></script>
        <!-- jquery Appear JS -->
        <script src="{{ asset('frontend/js/jquery.appear.js') }}"></script>
        <!-- Numinate JS -->
        <script src="{{ asset('frontend/js/numinate.min.js') }}"></script>
        <!-- Swiper JS -->
        <script src="{{ asset('frontend/js/swiper.min.js') }}"></script>
        <!-- Magnific JS -->
        <script src="{{ asset('frontend/js/jquery.magnific-popup.min.js') }}"></script>
        <!-- Circle Progress JS -->
        <script src="{{ asset('frontend/js/circle-progress.js') }}"></script>
        <!-- Scripts JS -->
        <script src="{{ asset('frontend/js/scripts.js') }}"></script>
        <!-- Revolution JS -->
        <script src="{{ asset('frontend/revolution/rslider.js') }}"></script>
        <script src="{{ asset('frontend/revolution/rbtools.min.js') }}"></script>
        <script src="{{ asset('frontend/revolution/rs6.min.js') }}"></script>
    </body>

</html>

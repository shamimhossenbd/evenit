@extends('frontend.master')
@section('content')
@include('frontend.common.pbmit-slider-area')

<!-- Icon box Start -->
@include('frontend.common.ihbox-bg-two active-onhover')
 <!-- Icon box End -->
    <!-- About Us Start -->
    @include('frontend.common.about')
    <!-- About Us End -->
    <!-- banner Us Start -->

    @include('frontend.common.banner')
    <!-- banner Us End -->


    <!-- Service Start -->
    @include('frontend.common.service')
    <!-- Service End -->

    <!-- Counter Start -->
    @include('frontend.common.counter')
    <!-- Counter End -->

    <!-- Tab  Start -->
    @include('frontend.common.start')
    <!-- Tab End -->

    <!-- Portfolio Start -->
    @include('frontend.common.portfolio')
    <!-- Portfolio End -->

    <!-- Testimonial Start -->
    @include('frontend.common.testimonial')
    <!-- testimonial End -->


    <!-- Appoinment Start -->
    @include('frontend.common.appoinment')
    <!-- Appoinment End -->


    <!-- Blog Start -->
    @include('frontend.common.blog')
    <!-- Blog End -->

@endsection

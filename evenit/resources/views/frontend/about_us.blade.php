@extends('frontend.master')
@section('content')

	<!-- Title Bar -->
		<div class="pbmit-title-bar-wrapper"style="background-image: url({{ asset($aboutData->breadcrumb_image) }});">
		<div class="container">
			<div class="pbmit-title-bar-content">
				<div class="pbmit-title-bar-content-inner">
					<div class="pbmit-tbar">
						<div class="pbmit-tbar-inner container">
							<h1 class="pbmit-tbar-title">ABOUT US</h1>
						</div>
					</div>
					<div class="pbmit-breadcrumb">
						<div class="pbmit-breadcrumb-inner">
							<span><a title="" href="{{ route('home') }}" class="home"><span>INDUSTREY</span></a></span>
							<span class="sep"><i class="pbmit-base-icon-angle-double-right"></i></span>
							<span><span class="post-root post post-post current-item">ABOUT US</span></span>
						</div>
					</div>
				</div>
			</div>
		</div>
		</div>
		<!-- Title Bar End-->

			<!-- About Us Start -->
            <section class="section-md">
				<div class="container">
					<div class="row">
						<div class="col-xl-6 col-md-12">
							<div class="about-us-img-one abut-us-inner">
								<img src="{{ asset($aboutData->image) }}" class="img-fluid w-100" alt="">
								<div class="button-wrapper">
									<a href="{{ $aboutData->button_link }}" class="button-link">
										<span class="button-content-wrapper">
											<span class="button-icon">
												<i aria-hidden="true" class="fa fa-youtube-play"></i>
											</span>
											<span class="button-text">See Our Industry</span>
										</span>
									</a>
								</div>
							</div>
						</div>
						<div class="col-xl-6 col-md-12">
							<div class="pbmit-element-miconheading-style-13 ">
								<div class="pbmit-heading-subheading">
									<h4 class="pbmit-subtitle">ABOUT OUR COMPANY</h4>
									<h2 class="pbmit-title">{{ $aboutData->title }}</h2>
								</div>
								<p>{{ $aboutData->description }}</p>
								<div class="row">
									<article class="pbmit-miconheading-style-13 col-md-12">
										<div class="pbmit-ihbox pbmit-ihbox-style-13">
											<div class="pbmit-ihbox-box d-flex align-items-start">
												<div class="pbmit-ihbox-icon">
													<div class="pbmit-ihbox-icon-wrapper">
														<i class="pbmit-industrey-icon pbmit-industrey-icon-professional"></i>
													</div>
												</div>
												<div class="pbmit-ihbox-contents">
													<h2 class="pbmit-element-title">{{ $aboutData->subtitle1 }}</h2>
													<div class="pbmit-heading-desc">{{ $aboutData->description1 }}</div>
												</div>
											</div>
										</div>
									</article>
									<article class="pbmit-miconheading-style-13 col-md-12">
										<div class="pbmit-ihbox pbmit-ihbox-style-13">
											<div class="pbmit-ihbox-box d-flex align-items-start">
												<div class="pbmit-ihbox-icon">
													<div class="pbmit-ihbox-icon-wrapper">
														<i class="pbmit-industrey-icon pbmit-industrey-icon-certificate"></i>
													</div>
												</div>
												<div class="pbmit-ihbox-contents">
													<h2 class="pbmit-element-title">{{ $aboutData->subtitle2 }}</h2>
													<div class="pbmit-heading-desc">{{ $aboutData->description2 }}</div>
												</div>
											</div>
										</div>
									</article>
									<article class="pbmit-miconheading-style-13 col-md-12">
										<div class="pbmit-ihbox pbmit-ihbox-style-13">
											<div class="pbmit-ihbox-box d-flex align-items-start">
												<div class="pbmit-ihbox-icon">
													<div class="pbmit-ihbox-icon-wrapper">
														<i class="pbmit-industrey-icon pbmit-industrey-icon-security-helmet"></i>
													</div>
												</div>
												<div class="pbmit-ihbox-contents">
													<h2 class="pbmit-element-title">{{ $aboutData->subtitle3 }}</h2>
													<div class="pbmit-heading-desc">{{ $aboutData->description3 }}</div>
												</div>
											</div>
										</div>
									</article>
								</div>
							</div>
						</div>
					</div>
				</div>
			</section>
            <!-- About Us End -->

			<!-- Counter Start -->
		 @include('frontend.common.counter')
			<!-- Counter End -->

			<!-- Team Start -->
			<section class="about-team">
				<div class="container">
					<div class="pbmit-heading-subheading text-center">
						<h4 class="pbmit-subtitle">KNOWLEDGEABLE TEAM</h4>
						<h2 class="pbmit-title">We have a dedicated & hardworking <br> team in our industry</h2>
					</div>
					<div class="row">
						<article class="pbmit-team-style-1 col-md-6 col-lg-3">
							<div class="pbminfotech-post-item">
								<div class="pbminfotech-team-image-box">
									<div class="pbmit-featured-wrapper">
										<img src="{{ asset('frontend/images/homepage-2/team/team-01.jpg') }}" class="img-fluid" alt="">
									</div>
								</div>
								<div class="pbminfotech-box-content d-flex justify-content-between align-items-center">
									<div class="pbmit-member-content">
										<div class="pbminfotech-box-team-position-wrap">
											<div class="pbminfotech-box-team-position">Founder, CEO</div>
										</div>
										<h5 class="pbmit-team-title">
											<a href="team-member-details.html">Justin Novak</a>
										</h5>
									</div>
									<div class="pbmit-member-social">
										<div class="pbmit-team-btn">
											<a class="pbmit-team-text" href="#">
												<i class="demo-icon pbmit-base-icon-plus"></i>
											</a>
										</div>
										<div class="pbminfotech-box-social-links">
											<ul class="pbmit-social-links pbmit-team-social-links">
												<li class="pbmit-social-li pbmit-social-facebook">
													<a href="#" title="Facebook" target="_blank">
														<span><i class="pbmit-base-icon-facebook-squared"></i></span>
													</a>
												</li>
												<li class="pbmit-social-li pbmit-social-twitter">
													<a href="#" title="Twitter" target="_blank">
														<span><i class="pbmit-base-icon-twitter"></i></span>
													</a>
												</li>
												<li class="pbmit-social-li pbmit-social-youtube">
													<a href="#" title="Youtube" target="_blank">
														<span><i class="pbmit-base-icon-youtube-play"></i></span>
													</a>
												</li>
												<li class="pbmit-social-li pbmit-social-linkedin">
													<a href="#" title="LinkedIn" target="_blank">
														<span><i class="pbmit-base-icon-linkedin-squared"></i></span>
													</a>
												</li>
											</ul>
										</div>
									</div>
								</div>
							</div>
						</article>
						<article class="pbmit-team-style-1 col-md-6 col-lg-3">
							<div class="pbminfotech-post-item">
								<div class="pbminfotech-team-image-box">
									<div class="pbmit-featured-wrapper">
										<img src="{{ asset('frontend/images/homepage-2/team/team-02.jpg') }}" class="img-fluid" alt="">
									</div>
								</div>
								<div class="pbminfotech-box-content d-flex justify-content-between align-items-center">
									<div class="pbmit-member-content">
										<div class="pbminfotech-box-team-position-wrap">
											<div class="pbminfotech-box-team-position">SENIOR ADVISOR</div>
										</div>
										<h5 class="pbmit-team-title">
											<a href="team-member-details.html">NORTON BERRY</a>
										</h5>
									</div>
									<div class="pbmit-member-social">
										<div class="pbmit-team-btn">
											<a class="pbmit-team-text" href="#">
												<i class="demo-icon pbmit-base-icon-plus"></i>
											</a>
										</div>
										<div class="pbminfotech-box-social-links">
											<ul class="pbmit-social-links pbmit-team-social-links">
												<li class="pbmit-social-li pbmit-social-facebook">
													<a href="#" title="Facebook" target="_blank">
														<span><i class="pbmit-base-icon-facebook-squared"></i></span>
													</a>
												</li>
												<li class="pbmit-social-li pbmit-social-twitter">
													<a href="#" title="Twitter" target="_blank">
														<span><i class="pbmit-base-icon-twitter"></i></span>
													</a>
												</li>
												<li class="pbmit-social-li pbmit-social-youtube">
													<a href="#" title="Youtube" target="_blank">
														<span><i class="pbmit-base-icon-youtube-play"></i></span>
													</a>
												</li>
												<li class="pbmit-social-li pbmit-social-linkedin">
													<a href="#" title="LinkedIn" target="_blank">
														<span><i class="pbmit-base-icon-linkedin-squared"></i></span>
													</a>
												</li>
											</ul>
										</div>
									</div>
								</div>
							</div>
						</article>
						<article class="pbmit-team-style-1 col-md-6 col-lg-3">
							<div class="pbminfotech-post-item">
								<div class="pbminfotech-team-image-box">
									<div class="pbmit-featured-wrapper">
										<img src="{{ asset('frontend/images/homepage-2/team/team-03.jpg') }}" class="img-fluid" alt="">
									</div>
								</div>
								<div class="pbminfotech-box-content d-flex justify-content-between align-items-center">
									<div class="pbmit-member-content">
										<div class="pbminfotech-box-team-position-wrap">
											<div class="pbminfotech-box-team-position">CO-FOUNDER, CEO</div>
										</div>
										<h5 class="pbmit-team-title">
											<a href="team-member-details.html">EDWARD SMITH
											</a>
										</h5>
									</div>
									<div class="pbmit-member-social">
										<div class="pbmit-team-btn">
											<a class="pbmit-team-text" href="#">
												<i class="demo-icon pbmit-base-icon-plus"></i>
											</a>
										</div>
										<div class="pbminfotech-box-social-links">
											<ul class="pbmit-social-links pbmit-team-social-links">
												<li class="pbmit-social-li pbmit-social-facebook">
													<a href="#" title="Facebook" target="_blank">
														<span><i class="pbmit-base-icon-facebook-squared"></i></span>
													</a>
												</li>
												<li class="pbmit-social-li pbmit-social-twitter">
													<a href="#" title="Twitter" target="_blank">
														<span><i class="pbmit-base-icon-twitter"></i></span>
													</a>
												</li>
												<li class="pbmit-social-li pbmit-social-youtube">
													<a href="#" title="Youtube" target="_blank">
														<span><i class="pbmit-base-icon-youtube-play"></i></span>
													</a>
												</li>
												<li class="pbmit-social-li pbmit-social-linkedin">
													<a href="#" title="LinkedIn" target="_blank">
														<span><i class="pbmit-base-icon-linkedin-squared"></i></span>
													</a>
												</li>
											</ul>
										</div>
									</div>
								</div>
							</div>
						</article>
						<article class="pbmit-team-style-1 col-md-6 col-lg-3">
							<div class="pbminfotech-post-item">
								<div class="pbminfotech-team-image-box">
									<div class="pbmit-featured-wrapper">
										<img src="{{ asset('frontend/images/homepage-2/team/team-04.jpg') }}" class="img-fluid" alt="">
									</div>
								</div>
								<div class="pbminfotech-box-content d-flex justify-content-between align-items-center">
									<div class="pbmit-member-content">
										<div class="pbminfotech-box-team-position-wrap">
											<div class="pbminfotech-box-team-position">ADVISOR</div>
										</div>
										<h5 class="pbmit-team-title">
											<a href="team-member-details.html">DAVID BECKHAM</a>
										</h5>
									</div>
									<div class="pbmit-member-social">
										<div class="pbmit-team-btn">
											<a class="pbmit-team-text" href="#">
												<i class="demo-icon pbmit-base-icon-plus"></i>
											</a>
										</div>
										<div class="pbminfotech-box-social-links">
											<ul class="pbmit-social-links pbmit-team-social-links">
												<li class="pbmit-social-li pbmit-social-facebook">
													<a href="#" title="Facebook" target="_blank">
														<span><i class="pbmit-base-icon-facebook-squared"></i></span>
													</a>
												</li>
												<li class="pbmit-social-li pbmit-social-twitter">
													<a href="#" title="Twitter" target="_blank">
														<span><i class="pbmit-base-icon-twitter"></i></span>
													</a>
												</li>
												<li class="pbmit-social-li pbmit-social-youtube">
													<a href="#" title="Youtube" target="_blank">
														<span><i class="pbmit-base-icon-youtube-play"></i></span>
													</a>
												</li>
												<li class="pbmit-social-li pbmit-social-linkedin">
													<a href="#" title="LinkedIn" target="_blank">
														<span><i class="pbmit-base-icon-linkedin-squared"></i></span>
													</a>
												</li>
											</ul>
										</div>
									</div>
								</div>
							</div>
						</article>
					</div>
				</div>
			</section>
			<!-- Team End -->

			<!-- testimonial Start -->
			<section class="testimonial-section-two">
				<div class="container pbmit-col-stretched-yes pbmit-col-right">
					<div class="row">
						<div class="col-md-12 col-xl-2">
							<div class="pbmit-heading-subheading text-light pt-3">
								<h4 class="pbmit-subtitle">OUR CUSTOMER SAY</h4>
							</div>
						</div>
						<div class="col-xl-6 col-md-12">
							<div class="pbmit-heading-subheading">
								<h2 class="pbmit-title">Here are some of our most valuable comments.</h2>
							</div>
						</div>
						<div class="col-xl-4">
							<div class="testimonial-arrow-two swiper-btn-custom d-flex flex-row-reverse"></div>
						</div>
					</div>
					<div class="pbmit-col-stretched-right">
						<div class="swiper-slider" data-arrows-class="testimonial-arrow-two" data-loop="true"  data-autoplay="true" data-dots="false" data-arrows="true" data-columns="2.5" data-margin="30" data-effect="slide">
							<div class="swiper-wrapper">
								<div class="swiper-slide">
									<!-- Slide1 -->
									<article class="pbmit-testimonial-style-2 pbmit-even pbmit-col-odd">
										<div class="pbminfotech-post-item d-flex">
											<div class="pbminfotech-box-img">
												<div class="pbmit-featured-wrapper">
													<img src="{{ asset('frontend/images/homepage-2/testimonial/testimonial-01.jpg') }}" class="img-fluid" alt="">
												</div>
											</div>
											<div class="pbminfotech-box-content">
												<div class="pbminfotech-testimonial-wrapper">
													<div class="pbminfotech-box-desc">
														<blockquote class="pbminfotech-testimonial-text">
															<p>“ After being forced to move twice within five years, our customers had a hard time finding us and our sales plummeted. The Trydus Co. not only revitalized our brand, but saved our nearly 100-year-old family business from the brink of ruin.”</p>
														</blockquote>
													</div>
													<div class="pbminfotech-author-wrapper d-flex">
														<div class="pbminfotech-box-author">
															<h3 class="pbminfotech-box-title">Amanda Pryor</h3>
															<div class="pbminfotech-testimonial-detail">Manager</div>
														</div>
													</div>
												</div>
											</div>
										</div>
									</article>
								</div>
								<div class="swiper-slide">
									<!-- Slide2 -->
									<article class="pbmit-testimonial-style-2 pbmit-even pbmit-col-odd">
										<div class="pbminfotech-post-item d-flex">
											<div class="pbminfotech-box-img">
												<div class="pbmit-featured-wrapper">
													<img src="{{ asset('frontend/images/homepage-2/testimonial/testimonial-02.jpg') }}" class="img-fluid" alt="">
												</div>
											</div>
											<div class="pbminfotech-box-content">
												<div class="pbminfotech-testimonial-wrapper">
													<div class="pbminfotech-box-desc">
														<blockquote class="pbminfotech-testimonial-text">
															<p>“ After being forced to move twice within five years, our customers had a hard time finding us and our sales plummeted. The Trydus Co. not only revitalized our brand, but saved our nearly 100-year-old family business from the brink of ruin.”</p>
														</blockquote>
													</div>
													<div class="pbminfotech-author-wrapper d-flex">
														<div class="pbminfotech-box-author">
															<h3 class="pbminfotech-box-title">Rick Jason</h3>
															<div class="pbminfotech-testimonial-detail">Manager</div>
														</div>
													</div>
												</div>
											</div>
										</div>
									</article>
								</div>
								<div class="swiper-slide">
									<!-- Slide3 -->
									<article class="pbmit-testimonial-style-2 pbmit-even pbmit-col-odd">
										<div class="pbminfotech-post-item d-flex">
											<div class="pbminfotech-box-img">
												<div class="pbmit-featured-wrapper">
													<img src="{{ asset('frontend/images/homepage-2/testimonial/testimonial-03.jpg') }}" class="img-fluid" alt="">
												</div>
											</div>
											<div class="pbminfotech-box-content">
												<div class="pbminfotech-testimonial-wrapper">
													<div class="pbminfotech-box-desc">
														<blockquote class="pbminfotech-testimonial-text">
															<p>“ After being forced to move twice within five years, our customers had a hard time finding us and our sales plummeted. The Trydus Co. not only revitalized our brand, but saved our nearly 100-year-old family business from the brink of ruin.”</p>
														</blockquote>
													</div>
													<div class="pbminfotech-author-wrapper d-flex">
														<div class="pbminfotech-box-author">
															<h3 class="pbminfotech-box-title">Cheryl Dunye</h3>
															<div class="pbminfotech-testimonial-detail">Managing Director</div>
														</div>
													</div>
												</div>
											</div>
										</div>
									</article>
								</div>
								<div class="swiper-slide">
									<!-- Slide4 -->
									<article class="pbmit-testimonial-style-2 pbmit-even pbmit-col-odd">
										<div class="pbminfotech-post-item d-flex">
											<div class="pbminfotech-box-img">
												<div class="pbmit-featured-wrapper">
													<img src="{{ asset('frontend/images/homepage-2/testimonial/testimonial-04.jpg') }}" class="img-fluid" alt="">
												</div>
											</div>
											<div class="pbminfotech-box-content">
												<div class="pbminfotech-testimonial-wrapper">
													<div class="pbminfotech-box-desc">
														<blockquote class="pbminfotech-testimonial-text">
															<p>“ After being forced to move twice within five years, our customers had a hard time finding us and our sales plummeted. The Trydus Co. not only revitalized our brand, but saved our nearly 100-year-old family business from the brink of ruin.”</p>
														</blockquote>
													</div>
													<div class="pbminfotech-author-wrapper d-flex">
														<div class="pbminfotech-box-author">
															<h3 class="pbminfotech-box-title">Striven Smith</h3>
															<div class="pbminfotech-testimonial-detail">CEO of Buildguy</div>
														</div>
													</div>
												</div>
											</div>
										</div>
									</article>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="client-section-one">
					<div class="container">
						<div class="row align-items-center">
							<div class="col-md-7">
								<div class="swiper-slider pbmit-client-light" data-autoplay="false" data-dots="false" data-arrows="false" data-columns="4" data-margin="30" data-effect="slide">
									<div class="swiper-wrapper">
										<div class="swiper-slide">
											<!-- Slide1 -->
											<article class="pbmit-client-style-1 white">
												<div class="pbmit-client-wrapper pbmit-client-with-hover-img">
												<h4 class="pbmit-hide">client 06</h4>
												<div class="pbmit-client-hover-img">
														<img src="{{ asset('frontend/images/homepage-2/client/client-06.png') }}"  alt="">
													</div>
													<div class="pbmit-featured-wrapper">
														<img src="{{ asset('frontend/images/homepage-2/client/client-dark-06.png') }}" class="img-fluid" alt="">
													</div>
												</div>
											</article>
										</div>
										<div class="swiper-slide">
											<!-- Slide2 -->
											<article class="pbmit-client-style-1 white">
												<div class="pbmit-client-wrapper pbmit-client-with-hover-img">
												<h4 class="pbmit-hide">client 05</h4>
												<div class="pbmit-client-hover-img">
														<img src="{{ asset('frontend/images/homepage-2/client/client-05.png') }}"  alt="">
													</div>
													<div class="pbmit-featured-wrapper">
														<img src="{{ asset('frontend/images/homepage-2/client/client-dark-05.png') }}" class="img-fluid" alt="">
													</div>
												</div>
											</article>
										</div>
										<div class="swiper-slide">
											<!-- Slide3 -->
											<article class="pbmit-client-style-1 white">
												<div class="pbmit-client-wrapper pbmit-client-with-hover-img">
												<h4 class="pbmit-hide">client 04</h4>
												<div class="pbmit-client-hover-img">
														<img src="{{ asset('frontend/images/homepage-2/client/client-04.png') }}"  alt="">
													</div>
													<div class="pbmit-featured-wrapper">
														<img src="{{ asset('frontend/images/homepage-2/client/client-dark-04.png') }}" class="img-fluid" alt="">
													</div>
												</div>
											</article>
										</div>
										<div class="swiper-slide">
											<!-- Slide4 -->
											<article class="pbmit-client-style-1 white">
												<div class="pbmit-client-wrapper pbmit-client-with-hover-img">
												<h4 class="pbmit-hide">client 03</h4>
												<div class="pbmit-client-hover-img">
														<img src="{{ asset('frontend/images/homepage-2/client/client-03.png') }}"  alt="">
													</div>
													<div class="pbmit-featured-wrapper">
														<img src="{{ asset('frontend/images/homepage-2/client/client-dark-03.png') }}" class="img-fluid" alt="">
													</div>
												</div>
											</article>
										</div>
										<div class="swiper-slide">
											<!-- Slide5 -->
											<article class="pbmit-client-style-1 white">
												<div class="pbmit-client-wrapper pbmit-client-with-hover-img">
												<h4 class="pbmit-hide">client 02</h4>
												<div class="pbmit-client-hover-img">
														<img src="{{ asset('frontend/images/homepage-2/client/client-02.png') }}"  alt="">
													</div>
													<div class="pbmit-featured-wrapper">
														<img src="{{ asset('frontend/images/homepage-2/client/client-dark-02.png') }}" class="img-fluid" alt="">
													</div>
												</div>
											</article>
										</div>
										<div class="swiper-slide">
											<!-- Slide6 -->
											<article class="pbmit-client-style-1 white">
												<div class="pbmit-client-wrapper pbmit-client-with-hover-img">
												<h4 class="pbmit-hide">client 01</h4>
												<div class="pbmit-client-hover-img">
														<img src="{{ asset('frontend/images/homepage-2/client/client-01.png') }}"  alt="">
													</div>
													<div class="pbmit-featured-wrapper">
														<img src="{{ asset('frontend/images/homepage-2/client/client-dark-01.png') }}" class="img-fluid" alt="">
													</div>
												</div>
											</article>
										</div>
									</div>
								</div>
							</div>
							<div class="col-md-5">
								<div class="client-ihbox">
									<div class="pbmit-ihbox pbmit-ihbox-style-2">
										<div class="pbmit-ihbox-box">
											<div class="pbmit-ihbox-headingicon"></div>
											<div class="pbmit-ihbox-contents">
												<h2 class="pbmit-element-title"> We have worked with <br>some awesome brands.</h2>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</section>
			<!-- testimonial End -->





@endsection

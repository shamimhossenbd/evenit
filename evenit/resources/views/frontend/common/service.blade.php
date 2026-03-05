  <section class="service-bg-one">
				<div class="container">
					<div class="pbmit-heading-subheading text-light text-center">
						<h4 class="pbmit-subtitle">WHAT WE DO FOR YOU!</h4>
						<h2 class="pbmit-title">We are provide to excellent and  <br>  marvelous our industries services</h2>
					</div>
					<div class="swiper-slider" data-autoplay="false" data-dots="true" data-arrows="false" data-columns="3" data-margin="30" data-effect="slide">
						<div class="swiper-wrapper">
                            @foreach ($services as $service )
							<div class="swiper-slide">
								<!-- Slide1 -->
								<article class="pbmit-service-style-1">
									<div class="pbminfotech-post-item">
										<div class="pbmit-service-img-wrapper">
											<div class="pbmit-featured-wrapper">
												<img src="{{ asset($service->image) }}" class="img-fluid" alt="{{ $service->title }}">
											</div>
										</div>
										<div class="pbminfotech-box-content">
											<div class="pbminfotech-box-content-inner">
												<div class="d-flex justify-content-between align-items-center">
													<h3 class="pbmit-service-title">
														<a href="{{ route('services.details',$service->slug) }}">{{ $service->title }}</a></h3>
													<div class="pbmit-service-icon-wrapper">
														<i class="{{ $service->icon }}"></i>
													</div>
												</div>
												<div class="pbmit-service-content">
													<p>{{ $service->subtitle }}</p>
												</div>
												<div class="pbmit-service-btn">
													<a class="btn-arrow" href="{{ route('services.details',$service->slug) }}"><span>View More</span></a>
												</div>
											</div>
										</div>
									</div>
								</article>
							</div>
                             @endforeach
						</div>
						<div class="pbmit-ihbox pbmit-ihbox-style-3">
							<div class="pbmit-ihbox-box">
								<div class="pbmit-ihbox-headingicon d-flex align-items-center">
									<div class="pbmit-ihbox-icon">
										<div class="pbmit-ihbox-icon-wrapper pbmit-ihbox-icon-type-image">
											<img src="{{ asset('frontend/images/homepage-1/testimonail/testimonial-01.jpg') }}" class="img-fluid" alt="testimonial">
										</div>
									</div>
									<div class="pbmit-ihbox-contents">
										<h2 class="pbmit-element-title">
											As a app web crawler expert, I help <a href="#">organizations adjust to the expanding<br> </a> significance of internet promoting.
										</h2>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</section>

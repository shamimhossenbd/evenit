@extends('frontend.master')
@section('content')
	<!-- Title Bar -->
		<div class="pbmit-title-bar-wrapper">
			<div class="container">
				<div class="pbmit-title-bar-content">
					<div class="pbmit-title-bar-content-inner">
						<div class="pbmit-tbar">
							<div class="pbmit-tbar-inner container">
							<h1 class="pbmit-tbar-title">PROJECT STYLE 1</h1>
							</div>
						</div>
						<div class="pbmit-breadcrumb">
							<div class="pbmit-breadcrumb-inner">
								<span><a title="" href="{{ route('home') }}" class="home"><span>INDUSTREY</span></a></span>
								<span class="sep"><i class="pbmit-base-icon-angle-double-right"></i></span>
								<span><span class="post-root post post-post current-item">PROJECT STYLE 1</span></span>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- Title Bar End-->

		<!-- Page Content -->
		<div class="page-content">

			<!-- Research Style 1 -->
			<section class="portfolio-style-1">
				<div class="container">
					<div class="row">
						<div class="col-md-4">
							<article class="pbmit-portfolio-style-1 Chemical">
								<div class="pbminfotech-post-content">
									<div class="pbmit-portfolio-img-wrapper">
										<div class="pbmit-featured-wrapper">
											<img src="{{ asset('frontend/images/homepage-1/portfolio/project-new-08.jpg') }}" class="img-fluid" alt="">
										</div>
										<div class="pbminfotech-icon-box pbminfotech-media-link">
											<a class="pbmit-lightbox" title="Chemical Industry Innovation" href="{{ asset('frontend/images/homepage-1/portfolio/project-new-08.jpg') }}">
												<i class="pbmit-base-icon-plus"></i>
											</a>
										</div>
									</div>
									<div class="pbminfotech-box-content">
										<div class="pbminfotech-titlebox">
											<h6 class="pbmit-port-cat">
												<a href="project-style-1.html" rel="tag">Chemical</a>
											</h6>
											<h3 class="pbmit-portfolio-title">
												<a href="project-single-details.html">Chemical Industry Innovation</a>
											</h3>
										</div>
									</div>
								</div>
							</article>
						</div>
						<div class="col-md-4">
							<article class="pbmit-portfolio-style-1 Factory">
								<div class="pbminfotech-post-content">
									<div class="pbmit-portfolio-img-wrapper">
										<div class="pbmit-featured-wrapper">
											<img src="{{ asset('frontend/images/homepage-1/portfolio/project-new-09.jpg') }}" class="img-fluid" alt="">
										</div>
										<div class="pbminfotech-icon-box pbminfotech-media-link">
											<a class="pbmit-lightbox" title="Manufacture Petroleum Camber" href="{{ asset('frontend/images/homepage-1/portfolio/project-new-09.jpg') }}">
												<i class="pbmit-base-icon-plus"></i>
											</a>
										</div>
									</div>
									<div class="pbminfotech-box-content">
										<div class="pbminfotech-titlebox">
											<h6 class="pbmit-port-cat">
												<a href="project-style-1.html" rel="tag">Factory</a>
											</h6>
											<h3 class="pbmit-portfolio-title">
												<a href="project-single-details.html">Manufacture Petroleum Camber</a>
											</h3>
										</div>
									</div>
								</div>
							</article>
						</div>
						<div class="col-md-4">
							<article class="pbmit-portfolio-style-1 Construction">
								<div class="pbminfotech-post-content">
									<div class="pbmit-portfolio-img-wrapper">
										<div class="pbmit-featured-wrapper">
											<img src="{{ asset('frontend/images/homepage-1/portfolio/project-new-01.jpg') }}" class="img-fluid" alt="">
										</div>
										<div class="pbminfotech-icon-box pbminfotech-media-link">
											<a class="pbmit-lightbox" title="Building Construction Project" href="{{ asset('frontend/images/homepage-1/portfolio/project-new-01.jpg') }}">
												<i class="pbmit-base-icon-plus"></i>
											</a>
										</div>
									</div>
									<div class="pbminfotech-box-content">
										<div class="pbminfotech-titlebox">
											<h6 class="pbmit-port-cat">
												<a href="project-style-1.html" rel="tag">Construction</a>
											</h6>
											<h3 class="pbmit-portfolio-title">
												<a href="project-single-details.html">Building Construction Project</a>
											</h3>
										</div>
									</div>
								</div>
							</article>
						</div>
					</div>
					<div class="row">
						<div class="col-md-4">
							<article class="pbmit-portfolio-style-1 Engineering">
								<div class="pbminfotech-post-content">
									<div class="pbmit-portfolio-img-wrapper">
										<div class="pbmit-featured-wrapper">
											<img src="{{ asset('frontend/images/homepage-1/portfolio/project-new-02.jpg') }}" class="img-fluid" alt="">
										</div>
										<div class="pbminfotech-icon-box pbminfotech-media-link">
											<a class="pbmit-lightbox" title="Boston Railway Elements" href="{{ asset('frontend/images/homepage-1/portfolio/project-new-02.jpg') }}">
												<i class="pbmit-base-icon-plus"></i>
											</a>
										</div>
									</div>
									<div class="pbminfotech-box-content">
										<div class="pbminfotech-titlebox">
											<h6 class="pbmit-port-cat">
												<a href="project-style-1.html" rel="tag">Engineering</a>
											</h6>
											<h3 class="pbmit-portfolio-title">
												<a href="project-single-details.html">Boston Railway Elements</a>
											</h3>
										</div>
									</div>
								</div>
							</article>
						</div>
						<div class="col-md-4">
							<article class="pbmit-portfolio-style-1 manufacture">
								<div class="pbminfotech-post-content">
									<div class="pbmit-portfolio-img-wrapper">
										<div class="pbmit-featured-wrapper">
											<img src="{{ asset('frontend/images/homepage-1/portfolio/project-new-03.jpg') }}" class="img-fluid" alt="">
										</div>
										<div class="pbminfotech-icon-box pbminfotech-media-link">
											<a class="pbmit-lightbox" title="GC Phoenix Engineering" href="{{ asset('frontend/images/homepage-1/portfolio/project-new-03.jpg') }}">
												<i class="pbmit-base-icon-plus"></i>
											</a>
										</div>
									</div>
									<div class="pbminfotech-box-content">
										<div class="pbminfotech-titlebox">
											<h6 class="pbmit-port-cat">
												<a href="project-style-1.html" rel="tag">Manufacture</a>
											</h6>
											<h3 class="pbmit-portfolio-title">
												<a href="project-single-details.html">GC Phoenix Engineering</a>
											</h3>
										</div>
									</div>
								</div>
							</article>
						</div>
						<div class="col-md-4">
							<article class="pbmit-portfolio-style-1 Industrial">
								<div class="pbminfotech-post-content">
									<div class="pbmit-portfolio-img-wrapper">
										<div class="pbmit-featured-wrapper">
											<img src="{{ asset('frontend/images/homepage-1/portfolio/project-new-04.jpg') }}" class="img-fluid" alt="">
										</div>
										<div class="pbminfotech-icon-box pbminfotech-media-link">
											<a class="pbmit-lightbox" title="Industry Logistic Solutions" href="{{ asset('frontend/images/homepage-1/portfolio/project-new-04.jpg') }}">
												<i class="pbmit-base-icon-plus"></i>
											</a>
										</div>
									</div>
									<div class="pbminfotech-box-content">
										<div class="pbminfotech-titlebox">
											<h6 class="pbmit-port-cat">
												<a href="project-style-1.html" rel="tag">Industrial</a>
											</h6>
											<h3 class="pbmit-portfolio-title">
												<a href="project-single-details.html">Industry Logistic Solutions</a>
											</h3>
										</div>
									</div>
								</div>
							</article>
						</div>
					</div>
					<div class="row">
						<div class="col-md-4">
							<article class="pbmit-portfolio-style-1 Construction">
								<div class="pbminfotech-post-content">
									<div class="pbmit-portfolio-img-wrapper">
										<div class="pbmit-featured-wrapper">
											<img src="{{ asset('frontend/images/homepage-1/portfolio/project-new-06.jpg') }}" class="img-fluid" alt="">
										</div>
										<div class="pbminfotech-icon-box pbminfotech-media-link">
											<a class="pbmit-lightbox" title="Construction Online Event" href="{{ asset('frontend/images/homepage-1/portfolio/project-new-06.jpg') }}">
												<i class="pbmit-base-icon-plus"></i>
											</a>
										</div>
									</div>
									<div class="pbminfotech-box-content">
										<div class="pbminfotech-titlebox">
											<h6 class="pbmit-port-cat">
												<a href="project-style-1.html" rel="tag">Construction</a>
											</h6>
											<h3 class="pbmit-portfolio-title">
												<a href="project-single-details.html">Construction Online Event</a>
											</h3>
										</div>
									</div>
								</div>
							</article>
						</div>
						<div class="col-md-4">
							<article class="pbmit-portfolio-style-1 Engineering">
								<div class="pbminfotech-post-content">
									<div class="pbmit-portfolio-img-wrapper">
										<div class="pbmit-featured-wrapper">
											<img src="{{ asset('frontend/images/homepage-1/portfolio/project-new-05.jpg') }}" class="img-fluid" alt="">
										</div>
										<div class="pbminfotech-icon-box pbminfotech-media-link">
											<a class="pbmit-lightbox" title="Mineral Specialty Solutions" href="{{ asset('frontend/images/homepage-1/portfolio/project-new-05.jpg') }}">
												<i class="pbmit-base-icon-plus"></i>
											</a>
										</div>
									</div>
									<div class="pbminfotech-box-content">
										<div class="pbminfotech-titlebox">
											<h6 class="pbmit-port-cat">
												<a href="project-style-1.html" rel="tag">Engineering</a>
											</h6>
											<h3 class="pbmit-portfolio-title">
												<a href="project-single-details.html">Mineral Specialty Solutions</a>
											</h3>
										</div>
									</div>
								</div>
							</article>
						</div>
						<div class="col-md-4">
							<article class="pbmit-portfolio-style-1 Industrial">
								<div class="pbminfotech-post-content">
									<div class="pbmit-portfolio-img-wrapper">
										<div class="pbmit-featured-wrapper">
											<img src="{{ asset('frontend/images/homepage-1/portfolio/project-new-07.jpg') }}" class="img-fluid" alt="">
										</div>
										<div class="pbminfotech-icon-box pbminfotech-media-link">
											<a class="pbmit-lightbox" title="SGA Recruitment Solutions" href="{{ asset('frontend/images/homepage-1/portfolio/project-new-07.jpg') }}">
												<i class="pbmit-base-icon-plus"></i>
											</a>
										</div>
									</div>
									<div class="pbminfotech-box-content">
										<div class="pbminfotech-titlebox">
											<h6 class="pbmit-port-cat">
												<a href="project-style-1.html" rel="tag">Industrial</a>
											</h6>
											<h3 class="pbmit-portfolio-title">
												<a href="project-single-details.html">SGA Recruitment Solutions</a>
											</h3>
										</div>
									</div>
								</div>
							</article>
						</div>
					</div>
				</div>
			</section>
			<!-- Research Style 1 End -->

		</div>
		<!-- Page Content End -->
@endsection

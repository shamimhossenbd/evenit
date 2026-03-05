@extends('frontend.master')
@section('content')
<!-- Title Bar -->
		<div class="pbmit-title-bar-wrapper">
			<div class="container">
				<div class="pbmit-title-bar-content">
					<div class="pbmit-title-bar-content-inner">
						<div class="pbmit-tbar">
							<div class="pbmit-tbar-inner container">
								<h1 class="pbmit-tbar-title"> Blog Grid View</h1>
							</div>
						</div>
						<div class="pbmit-breadcrumb">
							<div class="pbmit-breadcrumb-inner">
								<span><a title="" href="{{ route('home') }}" class="home"><span>INDUSTREY</span></a></span>
								<span class="sep"><i class="pbmit-base-icon-angle-double-right"></i></span>
								<span><span class="post-root post post-post current-item"> Blog Grid View</span></span>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- Title Bar End-->

         <!-- Page Content -->
         <div class="page-content">

            <!-- Blog Grid -->
            <section class="blog-grid section-lg">
				<div class="container">
					<div class="row">
						<div class="col-md-6 col-xl-4">
							<article class="pbmit-blog-style-1">
								<div class="post-item">
									<div class="pbmit-featured-container">
										<div class="pbmit-featured-wrapper">
											<img src="{{ asset('frontend/images/homepage-1/blog/blog-new-01.jpg') }}" class="img-fluid" alt="">
										</div>
										<div class="pbmit-meta-date-wrapper">
											<span>29 Jun 2021</span>
										</div>
									</div>
									<div class="pbminfotech-box-content">
										<div class="pbmit-meta-container">
											<div class="pbmit-meta-author-wrapper pbmit-meta-line">
												<a href="blog-classic.html" title="Posted admin" rel="author"> admin</a>
											</div>
											<div class="pbmit-meta-comment-wrapper pbmit-meta-line">
												<div class="pbmit-meta-category">
													<div class="pbmit-comment-wrapper">
														<span class="pbmit-meta pbmit-meta-comments">3
														<span class="pbmit-meta pbmit-comments-hide">Comments</span></span>
													</div>
												</div>
											</div>
										</div>
										<h3 class="pbmit-post-title">
											<a href="blog-single-details.html">We provide Asset Management and Monitoring System</a>
										</h3>
										<div class="pbminfotech-box-desc">Consectetur adipiscing elit sed do tempor labor dolore magna…</div>
									</div>
								</div>
							</article>
						</div>
						<div class="col-md-6 col-xl-4">
							<article class="pbmit-blog-style-1">
								<div class="post-item">
									<div class="pbmit-featured-container">
										<div class="pbmit-featured-wrapper">
											<img src="{{ asset('frontend/images/homepage-1/blog/blog-new-02.jpg') }}" class="img-fluid" alt="">
										</div>
										<div class="pbmit-meta-date-wrapper">
											<span>18 Jun 2021</span>
										</div>
									</div>
									<div class="pbminfotech-box-content">
										<div class="pbmit-meta-container">
											<div class="pbmit-meta-author-wrapper pbmit-meta-line">
												<a href="blog-classic.html" title="Posted admin" rel="author"> admin</a>
											</div>
											<div class="pbmit-meta-comment-wrapper pbmit-meta-line">
												<div class="pbmit-meta-category">
													<div class="pbmit-comment-wrapper">
														<span class="pbmit-meta pbmit-meta-comments">3
														<span class="pbmit-meta pbmit-comments-hide">Comments</span></span>
													</div>
												</div>
											</div>
										</div>
										<h3 class="pbmit-post-title">
											<a href="blog-single-details.html">MODERN STEEL FOR APPARATUS MIX &amp; FILLING CONSTRUCTION</a>
										</h3>
										<div class="pbminfotech-box-desc">Consectetur adipiscing elit sed do tempor labor dolore magna…</div>
									</div>
								</div>
							</article>
						</div>
						<div class="col-md-6 col-xl-4">
							<article class="pbmit-blog-style-1">
								<div class="post-item">
									<div class="pbmit-featured-container">
										<div class="pbmit-featured-wrapper">
											<img src="{{ asset('frontend/images/homepage-1/blog/blog-new-03.jpg') }}" class="img-fluid" alt="">
										</div>
										<div class="pbmit-meta-date-wrapper">
											<span>18 Jun 2021</span>
										</div>
									</div>
									<div class="pbminfotech-box-content">
										<div class="pbmit-meta-container">
											<div class="pbmit-meta-author-wrapper pbmit-meta-line">
												<a href="blog-classic.html" title="Posted admin" rel="author"> admin</a>
											</div>
											<div class="pbmit-meta-comment-wrapper pbmit-meta-line">
												<div class="pbmit-meta-category">
													<div class="pbmit-comment-wrapper">
														<span class="pbmit-meta pbmit-meta-comments">3
														<span class="pbmit-meta pbmit-comments-hide">Comments</span></span>
													</div>
												</div>
											</div>
										</div>
										<h3 class="pbmit-post-title">
											<a href="blog-single-details.html">GET THE BEST SOLUTIONS FOR WIND ENERGY SYSTEMS WORK</a>
										</h3>
										<div class="pbminfotech-box-desc">Consectetur adipiscing elit sed do tempor labor dolore magna…</div>
									</div>
								</div>
							</article>
						</div>
						<div class="col-md-6 col-xl-4">
							<article class="pbmit-blog-style-1">
								<div class="post-item">
									<div class="pbmit-featured-container">
										<div class="pbmit-featured-wrapper">
											<img src="{{ asset('frontend/images/homepage-1/blog/blog-new-04.jpg') }}" class="img-fluid" alt="">
										</div>
										<div class="pbmit-meta-date-wrapper">
											<span>29 Jun 2021</span>
										</div>
									</div>
									<div class="pbminfotech-box-content">
										<div class="pbmit-meta-container">
											<div class="pbmit-meta-author-wrapper pbmit-meta-line">
												<a href="blog-classic.html" title="Posted admin" rel="author"> admin</a>
											</div>
											<div class="pbmit-meta-comment-wrapper pbmit-meta-line">
												<div class="pbmit-meta-category">
													<div class="pbmit-comment-wrapper">
														<span class="pbmit-meta pbmit-meta-comments">3
														<span class="pbmit-meta pbmit-comments-hide">Comments</span></span>
													</div>
												</div>
											</div>
										</div>
										<h3 class="pbmit-post-title">
											<a href="blog-single-details.html">OUR ENGINEERS PROVIDE GUIDANCE FOR OIL AND GAS INDUSTRY WORKERS</a>
										</h3>
										<div class="pbminfotech-box-desc">Consectetur adipiscing elit sed do tempor labor dolore magna…</div>
									</div>
								</div>
							</article>
						</div>
						<div class="col-md-6 col-xl-4">
							<article class="pbmit-blog-style-1">
								<div class="post-item">
									<div class="pbmit-featured-container">
										<div class="pbmit-featured-wrapper">
											<img src="{{ asset('frontend/images/homepage-1/blog/blog-new-05.jpg') }}" class="img-fluid" alt="">
										</div>
										<div class="pbmit-meta-date-wrapper">
											<span>18 Jun 2021</span>
										</div>
									</div>
									<div class="pbminfotech-box-content">
										<div class="pbmit-meta-container">
											<div class="pbmit-meta-author-wrapper pbmit-meta-line">
												<a href="blog-classic.html" title="Posted admin" rel="author"> admin</a>
											</div>
											<div class="pbmit-meta-comment-wrapper pbmit-meta-line">
												<div class="pbmit-meta-category">
													<div class="pbmit-comment-wrapper">
														<span class="pbmit-meta pbmit-meta-comments">3
														<span class="pbmit-meta pbmit-comments-hide">Comments</span></span>
													</div>
												</div>
											</div>
										</div>
										<h3 class="pbmit-post-title">
											<a href="blog-single-details.html">WE ARE BEST FOR A ANY INDUSTRIAL & CONSTRUCTION RELATED SOLUTION</a>
										</h3>
										<div class="pbminfotech-box-desc">Consectetur adipiscing elit sed do tempor labor dolore magna…</div>
									</div>
								</div>
							</article>
						</div>
						<div class="col-md-6 col-xl-4">
							<article class="pbmit-blog-style-1">
								<div class="post-item">
									<div class="pbmit-featured-container">
										<div class="pbmit-featured-wrapper">
											<img src="{{ asset('frontend/images/homepage-1/blog/blog-new-06.jpg') }}" class="img-fluid" alt="">
										</div>
										<div class="pbmit-meta-date-wrapper">
											<span>18 Jun 2021</span>
										</div>
									</div>
									<div class="pbminfotech-box-content">
										<div class="pbmit-meta-container">
											<div class="pbmit-meta-author-wrapper pbmit-meta-line">
												<a href="blog-classic.html" title="Posted admin" rel="author"> admin</a>
											</div>
											<div class="pbmit-meta-comment-wrapper pbmit-meta-line">
												<div class="pbmit-meta-category">
													<div class="pbmit-comment-wrapper">
														<span class="pbmit-meta pbmit-meta-comments">3
														<span class="pbmit-meta pbmit-comments-hide">Comments</span></span>
													</div>
												</div>
											</div>
										</div>
										<h3 class="pbmit-post-title">
											<a href="blog-single-details.html">WE ARE ACHIEVING SUCCESS BY OUR STANDARD PRODUCTION & SOLUTIONS</a>
										</h3>
										<div class="pbminfotech-box-desc">Consectetur adipiscing elit sed do tempor labor dolore magna…</div>
									</div>
								</div>
							</article>
						</div>
						<div class="col-md-6 col-xl-4">
							<article class="pbmit-blog-style-1">
								<div class="post-item">
									<div class="pbmit-featured-container">
										<div class="pbmit-featured-wrapper">
											<img src="{{ asset('frontend/images/homepage-1/blog/blog-new-07.jpg') }}" class="img-fluid" alt="">
										</div>
										<div class="pbmit-meta-date-wrapper">
											<span>29 Jun 2021</span>
										</div>
									</div>
									<div class="pbminfotech-box-content">
										<div class="pbmit-meta-container">
											<div class="pbmit-meta-author-wrapper pbmit-meta-line">
												<a href="blog-classic.html" title="Posted admin" rel="author"> admin</a>
											</div>
											<div class="pbmit-meta-comment-wrapper pbmit-meta-line">
												<div class="pbmit-meta-category">
													<div class="pbmit-comment-wrapper">
														<span class="pbmit-meta pbmit-meta-comments">3
														<span class="pbmit-meta pbmit-comments-hide">Comments</span></span>
													</div>
												</div>
											</div>
										</div>
										<h3 class="pbmit-post-title">
											<a href="blog-single-details.html">WE ARE MASTER IN MANUFACTURING & DESIGNING INDUSTRIAL PRODUCTS</a>
										</h3>
										<div class="pbminfotech-box-desc">Consectetur adipiscing elit sed do tempor labor dolore magna…</div>
									</div>
								</div>
							</article>
						</div>
						<div class="col-md-6 col-xl-4">
							<article class="pbmit-blog-style-1">
								<div class="post-item">
									<div class="pbmit-featured-container">
										<div class="pbmit-featured-wrapper">
											<img src="{{ asset('frontend/images/homepage-1/blog/blog-new-08.jpg') }}" class="img-fluid" alt="">
										</div>
										<div class="pbmit-meta-date-wrapper">
											<span>18 Jun 2021</span>
										</div>
									</div>
									<div class="pbminfotech-box-content">
										<div class="pbmit-meta-container">
											<div class="pbmit-meta-author-wrapper pbmit-meta-line">
												<a href="blog-classic.html" title="Posted admin" rel="author"> admin</a>
											</div>
											<div class="pbmit-meta-comment-wrapper pbmit-meta-line">
												<div class="pbmit-meta-category">
													<div class="pbmit-comment-wrapper">
														<span class="pbmit-meta pbmit-meta-comments">3
														<span class="pbmit-meta pbmit-comments-hide">Comments</span></span>
													</div>
												</div>
											</div>
										</div>
										<h3 class="pbmit-post-title">
											<a href="blog-single-details.html">HIGH CONSTRUCTION TRAINING AND SAFETY PROVIDE BY OUR ENGINEERS</a>
										</h3>
										<div class="pbminfotech-box-desc">Consectetur adipiscing elit sed do tempor labor dolore magna…</div>
									</div>
								</div>
							</article>
						</div>
						<div class="col-md-6 col-xl-4">
							<article class="pbmit-blog-style-1">
								<div class="post-item">
									<div class="pbmit-featured-container">
										<div class="pbmit-featured-wrapper">
											<img src="{{ asset('frontend/images/homepage-1/blog/blog-new-09.jpg') }}" class="img-fluid" alt="">
										</div>
										<div class="pbmit-meta-date-wrapper">
											<span>18 Jun 2021</span>
										</div>
									</div>
									<div class="pbminfotech-box-content">
										<div class="pbmit-meta-container">
											<div class="pbmit-meta-author-wrapper pbmit-meta-line">
												<a href="blog-classic.html" title="Posted admin" rel="author"> admin</a>
											</div>
											<div class="pbmit-meta-comment-wrapper pbmit-meta-line">
												<div class="pbmit-meta-category">
													<div class="pbmit-comment-wrapper">
														<span class="pbmit-meta pbmit-meta-comments">3
														<span class="pbmit-meta pbmit-comments-hide">Comments</span></span>
													</div>
												</div>
											</div>
										</div>
										<h3 class="pbmit-post-title">
											<a href="blog-single-details.html">WE HAVE HARD WORKING WELDERS AND THEIR MANUFACTURING SUPERB</a>
										</h3>
										<div class="pbminfotech-box-desc">Consectetur adipiscing elit sed do tempor labor dolore magna…</div>
									</div>
								</div>
							</article>
						</div>
					</div>
				</div>
            </section>
            <!-- Blog Grid End -->

		</div>
		<!-- Page Content End -->
@endsection

@extends('frontend.master')
@section('content')

	<!-- Title Bar -->
		<div class="pbmit-title-bar-wrapper">
			<div class="container">
				<div class="pbmit-title-bar-content">
					<div class="pbmit-title-bar-content-inner">
						<div class="pbmit-tbar">
							<div class="pbmit-tbar-inner container">
								<h1 class="pbmit-tbar-title"> Services</h1>
							</div>
						</div>
						<div class="pbmit-breadcrumb">
							<div class="pbmit-breadcrumb-inner">
								<span><a title="" href="{{ route('home') }}" class="home"><span>INDUSTREY</span></a></span>
								<span class="sep"><i class="pbmit-base-icon-angle-double-right"></i></span>
								<span class="post-root post post-post current-item"> Services</span>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- Title Bar End-->

		<!-- Page Content -->
		<div class="page-content">

            <!-- service -->
            <section class="service-section">
				<div class="container">
					<div class="row">
                         @foreach ($services as $service )
						<div class="col-md-6 col-xl-4">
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
				</div>
            </section>
            <!-- service End -->

		</div>
		<!-- Page Content End -->
@endsection

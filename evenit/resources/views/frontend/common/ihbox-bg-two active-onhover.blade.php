<section class=" active-onhover">
				<div class="container">
					<div class="icon-box-two">
						<div class="row">
                            @foreach($onhoverData as $item)
							<article class="pbmit-miconheading-style-5 col-md-4">
								<div class="pbmit-ihbox pbmit-ihbox-style-5">
									<div class="pbmit-ihbox-box">
										<div class="pbmit-ihbox-headingicon d-flex align-items-center">
											<h2 class="pbmit-element-title">{{ \Illuminate\Support\Str::words($item->title, 5, '...') }}</h2>
											<div class="pbmit-ihbox-icon">
												<div class="pbmit-ihbox-icon-wrapper">
													{{-- <i class="pbmit-industrey-icon pbmit-industrey-icon-oil-industry"></i> --}}
                                                    <img  src="{{asset($item->image) }}" alt="{{ $item->title }}" class="pbmit-industrey-icon pbmit-industrey-icon-oil-industry" style="width: 50px; height: 50px;">
												</div>
											</div>
										</div>
										<div class="pbmit-ihbox-contents">
											<div class="pbmit-heading-desc">{{ \Illuminate\Support\Str::words($item->description, 15, '...') }}</div>
										</div>
									</div>
								</div>
							</article>
                            @endforeach
						</div>
					</div>
				</div>
            </section>

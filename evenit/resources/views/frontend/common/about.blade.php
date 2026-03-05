 <section class="section-md">
     <div class="container">
         <div class="row g-0">
             <div class="col-md-6">
                 <div class="about-single-one">
                     <div class="pbmit-heading-subheading">
                         <h4 class="pbmit-subtitle">ABOUT OUR COMPANY</h4>
                         <h2 class="pbmit-title">{{ $aboutData->title }}</h2>
                     </div>
                     <div class="about-us-single-one">
                         <ul class="list-group list-group-borderless">
                             <li class="list-group-item">{{ $aboutData->subtitle1 }}</li>
                             <li class="list-group-item"> {{ $aboutData->subtitle2 }}</li>
                             <li class="list-group-item"> {{ $aboutData->subtitle3 }}</li>
                         </ul>
                         <div class="progressbar">
                             <span class="progress-label">Quality Control System</span>
                             <div class="progress progress-lg progress-percent-bg">
                                 <div aria-valuemax="100" aria-valuemin="0" aria-valuenow="{{ $aboutData->quality }}"
                                     class="progress-bar aos aos-init aos-animate" data-aos-delay="200"
                                     data-aos-duration="1000" data-aos-easing="ease-in-out" data-aos="slide-right"
                                     role="progressbar" style="width:{{ $aboutData->quality }}%">
                                 </div>
                                 <span class="progress-percent" style=" right:120px">{{ $aboutData->quality }}%</span>
                             </div>
                         </div>
                         <div class="progressbar">
                             <span class="progress-label">Highly Professional Staff</span>
                             <div class="progress progress-lg progress-percent-bg">
                                 <div aria-valuemax="100" aria-valuemin="0"
                                     aria-valuenow="{{ $aboutData->professional }}"
                                     class="progress-bar aos aos-init aos-animate" data-aos-delay="200"
                                     data-aos-duration="1000" data-aos-easing="ease-in-out" data-aos="slide-right"
                                     role="progressbar" style="width:{{ $aboutData->professional }}%">
                                 </div>
                                 <span class="progress-percent"
                                     style=" right:100px">{{ $aboutData->professional }}%</span>
                             </div>
                         </div>
                     </div>
                 </div>
             </div>
             <div class="col-md-6">
                 <div class="about-us-img-one">
                     <img alt="" class="img-fluid" src="{{ asset($aboutData->image) }}">
                     <div class="button-wrapper">
                         <a class="button-link" href="{{ $aboutData->button_link }}">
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
         </div>
     </div>
 </section>

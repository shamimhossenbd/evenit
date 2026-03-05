<div class="pbmit-footer-overlay">
    <div class="pbmit-footer-overlay-inner">
        <div class="container">
            <div class="row">
                <div class="pbmit-footer-overlay-left col-xl-3 col-md-12"> </div>
                <div class="pbmit-footer-overlay-right col-xl-9 col-md-12">
                    <div class="pbmit-footer-contact-info">
                        <div class="pbmit-footer-contact-info-inner d-flex align-items-center">
                            <i class="pbmit-industrey-icon pbmit-base-icon-time-call"></i>
                            <div class="pbmit-footer-contact-info-wrap">
                                <span class="pbmit-label pbmit-label-2">Hot Line</span>+(88) {{ $header->phone }}
                            </div>
                        </div>
                    </div>
                    <div class="pbmit-footer-contact-info">
                        <div class="pbmit-footer-contact-info-inner d-flex align-items-center">
                            <i class="pbmit-industrey-icon pbmit-base-icon-email"></i>
                            <div class="pbmit-footer-contact-info-wrap">
                                <span class="pbmit-label pbmit-label-2">E-mail Address</span>{{ $header->email }}
                            </div>
                        </div>
                    </div>
                    <div class="pbmit-footer-contact-info">
                        <div class="pbmit-footer-contact-info-inner d-flex align-items-center">
                            <i class="pbmit-industrey-icon  pbmit-base-icon-send"></i>
                            <div class="pbmit-footer-contact-info-wrap">
                                <span class="pbmit-label pbmit-label-2">Our Location</span>{{$header->address  }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<footer class="footer site-footer">
    <div class="pbmit-footer-widget-area">
        <div class="container">
            <div class="row">
                <div class="pbmit-footer-widget-col-1 col-md-6 col-lg-3">
                    <aside class="widget widget-last">
                        <div class="textwidget">
                            <form>
                                <div class="form-fields">
                                    <div class="pbmit-footer-newsletter">
                                        <i aria-hidden="true" class="pbmit-industrey-icon pbmit-base-icon-mailbox"></i>
                                        <h4>Sign up for industrey alert, news &amp; inslights</h4>
                                        <div class="pbmit-footer-newsletter-form">
                                            <label>Email address</label>
                                            <input class="form-control" name="EMAIL" placeholder="Email address"
                                                required="" type="email">
                                            <button type="submit" value="Sign up"><span>Subscribe</span></button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </aside>
                </div>
                <div class="pbmit-footer-widget-col-2 col-md-6 col-lg-3">
                    <div class="widget">
                        <h2 class="widget-title">INDUSTREY WP THEME</h2>
                        <div class="textwidget">
                            <p>A leading developer of A-grade commercial, industrial and residential projects in USA.
                                Since its foundation the company has doubled its turnover year on year, with its staff
                                numbers.<br>
                                <a class="btn-arrow" href="homepage-2.html"><span>Get a quote</span></a>
                            </p>
                        </div>
                    </div>
                </div>
                <div class="pbmit-footer-widget-col-3 col-md-12 col-lg-3">
                    <div class="widget">
                        <h2 class="widget-title">COMPANY INFO</h2>
                        <ul class="pbmit-rpw-list">
                            <li><a href="about-us.html">About Us</a></li>
                            <li><a href="about-us.html">News & Media</a></li>
                            <li><a href="project-single-details.html">Our Projects</a></li>
                            <li><a href="our-team-member.html">Meet Our Team</a></li>
                            <li><a href="contact-us.html">Contact Us</a></li>
                            <li><a href="services-details.html">Careers</a></li>
                        </ul>
                    </div>
                </div>
                <div class="pbmit-footer-widget-col-4 col-md-6 col-lg-3">
                    <div class="widget">
                        <h2 class="widget-title">QUICK CONTACT</h2>
                        <div class="textwidget">
                            <p>2307 Beverley Rd Brooklyn, New York 11226 United States.</p>
                            <p>If you have any questions or need help, feel free to contact with our team.</p>
                            <h3 class="footer-phone">(002) 01061245741</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@include('frontend.body.footer-bottom')
</footer>

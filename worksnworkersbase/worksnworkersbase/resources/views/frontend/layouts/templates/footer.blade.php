<footer class="mt-5">
    <div class="container pl-5 pr-5">

        @if (request()->is('/'))

        <div class="subscribe-area">
            <div class="section-title">
                <h2>Subscribe Newsletter</h2>
            </div>
            <div class="subscribe-shape">
                <img src="{{ asset('frontend/images/dollar-baggg.png') }}" alt="">
                <img src="{{ asset('frontend/images/dollar-baggg.png') }}" alt="">
                <img src="{{ asset('frontend/images/dollar-baggg.png') }}" alt="">
                <img src="{{ asset('frontend/images/dollar-baggg.png') }}" alt="">
                
                <img src="{{ asset('frontend/images/dollar-baggg.png') }}" alt="">
            </div>
            <div class="subscribe-item">
                <form action="{{ route('newsletter.store') }}" method="post" class="newsletter-form" data-toggle="validator" novalidate="true">
                @csrf

                <input type="email" class="form-control" placeholder="Enter Your Email" name="email" autocomplete="off" required>
                <button class="btn subscribe-btn disabled" type="submit" style="pointer-events: all; cursor: pointer;">
                    Subscribe
                </button>
                <div id="validator-newsletter" class="form-result"></div>
            </form>
            </div>
        </div>
        @endif

        <div class="block py-4">
        <div class="container">
            <div class="row">
                <div class="col-sm column">
                    <div class="widget">
                        <div class="about_widget">
                            <div class="logo">
                                <a href="{{ route('homepage') }}" title=""><img src="{{ $setting->site_logo_path }}" alt="" width="200px" /></a>
                            </div>
                            {{-- @if (!empty($setting->location))
                                <span>{{ $setting->location }}</span>
                            @endif
                            @if (!empty($setting->phone))
                                <span><a href="tel:{{ $setting->phone }}">{{ $setting->phone }}</a></span>
                            @endif
                            @if (!empty($setting->mobile))
                                <span><a href="tel:{{ $setting->mobile }}">{{ $setting->mobile }}</a></span>
                            @endif
                            @if (!empty($setting->default_email_address))
                                <span><a href="mailto:{{ $setting->default_email_address }}">{{ $setting->default_email_address }}</a></span>
                            @endif --}}
                            {{-- <div class="social">
                                @if (!empty($setting->social_facebook))
                                    <a href="{{ $setting->social_facebook }}" title="facebook" target="_blank"><i class="fa fa-facebook"></i></a>
                                @endif
                                @if (!empty($setting->social_twitter))
                                    <a href="{{ $setting->social_twitter }}" title="twitter" target="_blank"><i class="fa fa-twitter"></i></a>
                                @endif
                                @if (!empty($setting->social_instagram))
                                    <a href="{{ $setting->social_instagram }}" title="instagram" target="_blank"><i class="fa fa-instagram"></i></a>
                                @endif
                                @if (!empty($setting->social_linkedin))
                                    <a href="{{ $setting->social_linkedin }}" title="linkedin" target="_blank"><i class="fa fa-linkedin"></i></a>
                                @endif
                            </div> --}}
                        </div><!-- About Widget -->
                    </div>
                </div>

                <div class="col-sm column">
                    <div class="widget">
                        <h3 class="footer-title">WorknWorkers</h3>
                        <div class="link_widgets3 nolines">
                            <div class="row">
                                <div class="col-lg-12">
                                    @if ($aboutUs = PageHelper::getPageBySlug('about-us'))
                                        <a href="{{ route('page.show', ['slug' => $aboutUs->slug]) }}" title="">{{ $aboutUs->name }}</a>
                                    @endif
                                    @if ($termsConditions = PageHelper::getPageBySlug('terms-conditions'))
                                        <a href="{{ route('page.show', ['slug' => $termsConditions->slug]) }}" title="">{{ $termsConditions->name }}</a>
                                    @endif
                                    @if ($privacyPolicy = PageHelper::getPageBySlug('privacy-policy'))
                                        <a href="{{ route('page.show', ['slug' => $privacyPolicy->slug]) }}" title="">{{ $privacyPolicy->name }}</a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-sm column">
                    <div class="widget">
                        <h3 class="footer-title">Job Seekers</h3>
                        {{-- <div class="about_widget">
                            <div class="social mt-0">
                                @if (!empty($setting->social_facebook))
                                    <a href="{{ $setting->social_facebook }}" title="facebook" target="_blank"><i class="fa fa-facebook"></i></a>
                                @endif
                                @if (!empty($setting->social_twitter))
                                    <a href="{{ $setting->social_twitter }}" title="twitter" target="_blank"><i class="fa fa-twitter"></i></a>
                                @endif
                                @if (!empty($setting->social_instagram))
                                    <a href="{{ $setting->social_instagram }}" title="instagram" target="_blank"><i class="fa fa-instagram"></i></a>
                                @endif
                                @if (!empty($setting->social_linkedin))
                                    <a href="{{ $setting->social_linkedin }}" title="linkedin" target="_blank"><i class="fa fa-linkedin"></i></a>
                                @endif
                            </div>
                        </div><!-- About Widget --> --}}
                        <div class="link_widgets3 nolines">
                            <div class="row">
                                <div class="col-lg-12">
                                    @if (Auth::guest())
                                        <a href="{{ url('login') }}" title="">Create/Log In Account</a>
                                    @endif
                                    <a href="{{ route('job.index') }}" title="">Search Jobs</a>
                                    
                                    @if (Auth::guest())
                                        <a href="{{ url('upload-cv') }}" title="">Upload Resume</a>
                                    @endif

                                    @if (PageHelper::getPageBySlug('faq'))
                                        <a href="{{ url('faq') }}">FAQ</a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-sm column">
                    <div class="widget">
                        <h3 class="footer-title">Employers</h3>
                        {{-- <div class="link_widgets3 nolines">
                            <div class="row">
                                <div class="col-lg-12">
                                    <a href="#" title="">Product </a>
                                    <a href="#" title="">Terms &amp; Policies </a>
                                    <a href="#" title="">FAQ’s </a>
                                    <a href="#" title="">Jobs Packages </a>
                                    <a href="#" title="">CV Packages</a>
                                </div>
                            </div>
                        </div> --}}
                        <div class="link_widgets3 nolines">
                            <div class="row">
                                <div class="col-lg-12">
                                    @if (Auth::guest())
                                        <a href="{{ route('register') }}" title="">Register Free</a>
                                    @endif

                                    @if (!Auth::check())
                                        <a href="{{ route('login') }}" title="">Post Jobs For Free</a>
                                    @elseif(Auth::check() && Auth::user()->isEmployer())
                                        <a href="{{ route('employer.jobs.create') }}" title="">Post Jobs For Free</a>
                                    @endif

                                    @if (PageHelper::getPageBySlug('faq'))
                                        <a href="{{ url('faq') }}">FAQ</a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-sm column">
                    <div class="widget">
                        <h3 class="footer-title">Contact Us</h3>
                        <div class="about_widget" style="margin-top: -7px;">
                            @if (!empty($setting->location))
                                <span>{{ $setting->location }}</span>
                            @endif
                            @if (!empty($setting->phone))
                                <span><a href="tel:{{ $setting->phone }}">{{ $setting->phone }}</a></span>
                            @endif
                            @if (!empty($setting->mobile))
                                <span><a href="tel:{{ $setting->mobile }}">{{ $setting->mobile }}</a></span>
                            @endif
                            @if (!empty($setting->default_email_address))
                                <span>Email: <a href="mailto:{{ $setting->default_email_address }}">{{ $setting->default_email_address }}</a></span>
                            @endif
                            <span>Connect With Us</span>
                            <div class="social mt-1">
                                @if (!empty($setting->social_facebook))
                                    <a href="{{ $setting->social_facebook }}" class="social-circle" title="facebook" target="_blank"><i class="fa fa-facebook"></i></a>
                                @endif
                                @if (!empty($setting->social_twitter))
                                    <a href="{{ $setting->social_twitter }}" class="social-circle" title="twitter" target="_blank"><i class="fa fa-twitter"></i></a>
                                @endif
                                @if (!empty($setting->social_instagram))
                                    <a href="{{ $setting->social_instagram }}" class="social-circle" title="instagram" target="_blank"><i class="fa fa-instagram"></i></a>
                                @endif
                                @if (!empty($setting->social_linkedin))
                                    <a href="{{ $setting->social_linkedin }}" class="social-circle" title="linkedin" target="_blank"><i class="fa fa-linkedin"></i></a>
                                @endif
                            </div>
                        </div><!-- About Widget -->
                    </div>
                </div>

                {{-- <div class="col-lg-3 column">
                    <div class="widget">
                        <div class="download_widget">
                            <a href="#" title=""><img src="{{ asset('frontend/images/resource/dw1.png') }}" alt="" /></a>
                            <a href="#" title=""><img src="{{ asset('frontend/images/resource/dw2.png') }}" alt="" /></a>
                        </div>
                    </div>
                </div> --}}
            </div>
        </div>
    </div>
    {{-- <div class="bottom-line py-2">
        <span>{!! $setting->footer_copyright_text !!} Developed by <a href="https://reverhub.com" target="_blank">Rever Hub</a></span>
        <a href="#scrollup" class="scrollup d-none" title=""><i class="la la-arrow-up"></i></a>
    </div> --}}

    <div class="copyright-area">
        <div class="row">
            <div class="col-lg-12">
                <div class="bottom-line py-2">
                    <span>{!! $setting->footer_copyright_text !!} Developed by <a href="https://reverhub.com" target="_blank">Rever Hub</a></span>
                    <a href="#scrollup" class="scrollup d-none" title=""><i class="la la-arrow-up"></i></a>
                </div>
            </div>

        </div>
    </div>


    </div>


    {{-- toggle mode , TODO --}}
    
    {{-- <div class="switch-box">
        <label id="switch" class="switch">
            <input type="checkbox" onchange="toggleTheme()" id="slider">
            <span class="slider round" title="Dark Mode Toggle"></span>
        </label>
    </div> --}}
</footer>

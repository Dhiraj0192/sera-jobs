<div class="responsive-header">
    <div class="responsive-menubar">
        <div class="res-logo"><a href="{{ route('homepage') }}" title=""><img src="{{ $setting->site_logo_path }}" alt="{{ $setting->site_name }}" /></a></div>
        <div class="menu-resaction">
            <div class="res-openmenu">
                <img src="{{ asset('frontend/images/icon.png') }}" alt="" /> Menu
            </div>
            <div class="res-closemenu">
                <img src="{{ asset('frontend/images/icon2.png') }}" alt="" /> Close
            </div>
        </div>
    </div>
    <div class="responsive-opensec">
        <div class="btn-extars">
            @if (!Auth::check())
                <a href="{{ route('login') }}" title="" class="post-job-btn"><i class="la la-plus"></i>Post Jobs</a>
                
                <ul class="account-btns">
                    <li class="signup-popup"><a href="{{ route('register') }}"><i class="la la-key"></i> Sign Up</a></li>
                    <li class="signin-popup"><a href="{{ route('login') }}"><i class="la la-external-link-square"></i> Login</a></li>
                </ul>
            @elseif(Auth::check())
                @if (Auth::user()->isEmployer())
                    <a href="{{ route('employer.jobs.create') }}" title="" class="post-job-btn"><i class="la la-plus"></i>Post Jobs</a>
                @endif

                <ul class="account-btns">
                    <li class="signup-popup"><a href="{{ CommonHelper::getDashboardUrl() }}"><i class="la la-tachometer"></i> Dashboard</a></li>

                    @if(Auth::user()->isImpersonating())
                        <li class="signup-popup">
                            <a href="{{ action('UserController@stopImpersonate') }}"><i class="la la-stop"></i> Stop Access</a>
                        </li>
                    @else
                        <li class="signin-popup"><a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i class="la la-lock"></i> Logout</a></li>
                    @endif
                   
                </ul>
            @endif
        </div><!-- Btn Extras -->
        <form class="res-search" method="GET" action="{{ route('job.index') }}">
            <input type="text" name="search" placeholder="Job title, keywords or company name" />
            <button type="submit"><i class="la la-search"></i></button>
        </form>
        <div class="responsivemenu">
            @include('frontend.layouts.templates.navigation')
        </div>
    </div>
</div>

<header class="stick-top">
    <div class="menu-sec">
        <div class="container">
            <div class="logo">
                <a href="{{ route('homepage') }}" title=""><img src="{{ $setting->site_logo_path }}" alt="{{ $setting->site_name }}" /></a>
            </div><!-- Logo -->
            <div class="my-profiles-sec">
                <span><img src="{{ $loggedInUser->image_thumb_path }}" class="img-50x50" alt="" /> {{ $loggedInUser->name }} <i class="la la-bars"></i></span>
            </div>
            {{-- <div class="wishlist-dropsec">
                <span><i class="la la-heart"></i><strong>3</strong></span>
                <div class="wishlist-dropdown">
                    <ul class="scrollbar">
                        <li>
                            <div class="job-listing">
                                <div class="job-title-sec">
                                    <div class="c-logo"> <img src="images/resource/l1.png" alt="" /> </div>
                                    <h3><a href="#" title="">Web Designer / Developer</a></h3>
                                    <span>Massimo Artemisis</span>
                                </div>
                            </div><!-- Job -->
                        </li>
                        <li>
                            <div class="job-listing">
                                <div class="job-title-sec">
                                    <div class="c-logo"> <img src="images/resource/l2.png" alt="" /> </div>
                                    <h3><a href="#" title="">C Developer (Senior) C .Net</a></h3>
                                    <span>StarHealth</span>
                                </div>
                            </div><!-- Job -->
                        </li>
                        <li>
                            <div class="job-listing">
                                <div class="job-title-sec">
                                    <div class="c-logo"> <img src="images/resource/l3.png" alt="" /> </div>
                                    <h3><a href="#" title="">Marketing Director</a></h3>
                                    <span>Tix Dog</span>
                                </div>
                            </div><!-- Job -->
                        </li>
                        <li>
                            <div class="job-listing">
                                <div class="job-title-sec">
                                    <div class="c-logo"> <img src="images/resource/l4.png" alt="" /> </div>
                                    <h3><a href="#" title="">Web Designer / Developer</a></h3>
                                    <span>Massimo Artemisis</span>
                                </div>
                            </div><!-- Job -->
                        </li>
                        <li>
                            <div class="job-listing">
                                <div class="job-title-sec">
                                    <div class="c-logo"> <img src="images/resource/l5.png" alt="" /> </div>
                                    <h3><a href="#" title="">Web Designer / Developer</a></h3>
                                    <span>Massimo Artemisis</span>
                                </div>
                            </div><!-- Job -->
                        </li>
                    </ul>
                </div>
            </div> --}}
            <nav>
                @include('frontend.layouts.templates.navigation')
            </nav><!-- Menus -->
        </div>
    </div>
</header>
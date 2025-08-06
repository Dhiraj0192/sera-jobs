<div class="responsive-header theme-background-mobile">
    <div class="responsive-menubar">
        <div class="res-logo">
            <a href="{{ route('homepage') }}" title="">
                <img src="{{ $setting->site_logo_path }}" alt="" />
            </a>
        </div>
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
                    <li><a href="{{ route('upload-cv') }}"><i class="la la-upload"></i> Upload CV</a></li>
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

{{-- <header class="{{ (isset($mainLayout) && $mainLayout == true) ? 'stick-top forsticky white' : 'gradient' }}" > --}}
<header class="{{ (isset($mainLayout) && $mainLayout == true) ? 'stick-top forsticky white' : 'stick-top forsticky white' }}" >
    <div class="menu-sec mt-0">
        <div class="container-fluid theme-background">
            <div class="container">
                <div class="row">
                    <div class="col mt-2">
                        <div class="logo">
                            <a href="{{ route('homepage') }}" title="">
                                @if (isset($mainLayout) && $mainLayout == true)
                                    <img class="hidesticky" src="{{ $setting->site_logo_path }}" alt="" />
                                    <img class="showsticky" src="{{ $setting->site_logo_path }}" alt="" />
                                @else
                                    <img src="{{ $setting->site_logo_path }}" alt="" />
                                @endif
                                
                                
                            </a>
                        </div><!-- Logo -->
                    </div>
                    <div class="col header-background">
                        <div class="row mt-2">
                            <div class="col-12">
                                <div class="btn-extars">
                                    
                                    @if (!Auth::check())
                                        <a href="{{ route('login') }}" title="" class="post-job-btn"><i class="la la-plus"></i>Post Jobs Free</a>
                                    @elseif(Auth::check() && Auth::user()->isEmployer())
                                        <a href="{{ route('employer.jobs.create') }}" title="" class="post-job-btn"><i class="la la-plus"></i>Post Jobs Free</a>
                                    @endif
                                    <ul class="account-btns">
                                        @auth
                                            <li class="signup-popup"><a href="{{ CommonHelper::getDashboardUrl() }}"><i class="la la-tachometer"></i> Dashboard</a></li>

                                            @if(Auth::user()->isImpersonating())
                                                <li class="signup-popup">
                                                    <a href="{{ action('UserController@stopImpersonate') }}"><i class="la la-stop"></i> Stop Access</a>
                                                </li>
                                            @else
                                                <li class="signin-popup"><a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i class="la la-lock"></i> Logout</a></li>
                                            @endif

                    
                                            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                                @csrf
                                            </form>
                                        @else
                                            <li class="signup-popup"><a href="{{ route('register') }}"><i class="la la-key"></i> Sign Up</a></li>
                                            <li class="signin-popup"><a href="{{ route('login') }}"><i class="la la-external-link-square"></i> Login</a></li>
                                        @endauth
                                    </ul>
                                </div><!-- Btn Extras -->
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <nav class="mr-0">
                                    @include('frontend.layouts.templates.navigation')
                                </nav><!-- Menus -->
                            </div>
                        </div>
                    </div>
                </div>
            </div><!-- container -->
        </div><!-- container-fluid -->
    </div>
</header>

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
                    <li class="signin-popup"><a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i class="la la-lock"></i> Logout</a></li>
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
            <div class="wishlist-dropsec">
                <span><i class="la la-heart"></i><strong>{{ $shortListedJobsCount }}</strong></span>
                <div class="wishlist-dropdown">
                    @if ($shortListedJobs->isEmpty())
                        <p>No Record Found.</p>
                    @else
                        <ul class="scrollbar">
                            @foreach ($shortListedJobs as $shortListedJob)
                                <li>
                                    <div class="job-listing">
                                        <div class="job-title-sec">
                                            <div class="c-logo px-4"> <img src="{{ $shortListedJob->job->employer->image_thumb_path }}" alt="" /> </div>
                                            <h3><a href="{{ route('job.show', $shortListedJob->job->slug) }}" title="">{{ $shortListedJob->job->title }}</a></h3>
                                            <span>{{ $shortListedJob->job->employer->name }}</span>
                                        </div>
                                    </div><!-- Job -->
                                </li>
                            @endforeach
                        </ul>
                        <div class="col-lg-12">
                            <div class="browse-all-cat mt-0">
                                <a href="{{ route('candidate.shortlist.index') }}" title="">View All</a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
            <nav>
                @include('frontend.layouts.templates.navigation')
            </nav><!-- Menus -->
        </div>
    </div>
</header>
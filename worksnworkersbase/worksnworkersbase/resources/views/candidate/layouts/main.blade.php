<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    
    <meta name="description" content="{{ $setting->seo_meta_description }}">
    <meta name="keywords" content="{{ $setting->seo_meta_keyword }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    {{-- Google Tag Manager Head --}}
    @if (!empty($setting->google_tag_manager_head))
        {!! $setting->google_tag_manager_head !!}
    @endif

    <!-- SITE TITLE -->
    <title>@yield('title') | {{ $setting->site_title }}</title>

    <!-- Favicon Icon -->
    <link rel="shortcut icon" type="image/x-icon" href="{{ $setting->site_favicon_path }}">

    @yield('styles_top')

    <!-- Styles -->
	<link rel="stylesheet" type="text/css" href="{{ asset('frontend/css/bootstrap-grid.css') }}">
	<link rel="stylesheet" href="{{ asset('frontend/css/icons.css') }}">
	<link rel="stylesheet" href="{{ asset('frontend/css/animate.min.css') }}">
	<link rel="stylesheet" type="text/css" href="{{ asset('frontend/css/style.css') }}">
	<link rel="stylesheet" type="text/css" href="{{ asset('frontend/css/responsive.css') }}">
	<link rel="stylesheet" type="text/css" href="{{ asset('frontend/css/chosen.css') }}">
	<link rel="stylesheet" type="text/css" href="{{ asset('frontend/css/colors/colors.css') }}">
	<link rel="stylesheet" type="text/css" href="{{ asset('frontend/css/bootstrap.css') }}">
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('frontend/css/custom.css') }}">

    @yield('styles')
</head>
    
<body>
    {{-- Google Tag Manager Body --}}
    @if (!empty($setting->google_tag_manager_body))
        {!! $setting->google_tag_manager_body !!}
    @endif

    <div class="page-loading">
        <img src="{{ asset('frontend/images/loader.gif') }}" alt="" />
    </div>

    @php
        // Global php variables for candidate templates
        $loggedInUser = Auth::user();
    @endphp
    
    <div class="theme-layout" id="scrollup">

        @include('candidate.layouts.templates.header')

        @include('candidate.layouts.templates.banner')

        <!-- END MAIN CONTENT -->
        <div class="main_content">
            @include('frontend.layouts.templates.alert')
            
            @yield('content')
        </div>
        <!-- END MAIN CONTENT -->

        <form id="logout-form" action="{{ route('logout') }}" method="POST">
            @csrf
        </form>

        @include('frontend.layouts.templates.footer')
    </div>

    @include('candidate.layouts.templates.sliding-sidebar')

    <script data-cfasync="false" src="{{ asset('frontend/js/email-decode.min.js') }}"></script>
    <script src="{{ asset('frontend/js/jquery.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('frontend/js/modernizr.js') }}" type="text/javascript"></script>
    <script src="{{ asset('frontend/js/script.js') }}" type="text/javascript"></script>
    <script src="{{ asset('frontend/js/bootstrap.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('frontend/js/wow.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('frontend/js/slick.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('frontend/js/parallax.js') }}" type="text/javascript"></script>
    <script src="{{ asset('frontend/js/select-chosen.js') }}" type="text/javascript"></script>
    <script src="{{ asset('candidate/js/circle-progress.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('candidate/js/tag.js') }}" type="text/javascript"></script>

    <!-- custom functionality js -->
    <script src="{{ asset('frontend/js/custom-functionality.js') }}"></script>

    @yield('scripts')
</body>
</html>
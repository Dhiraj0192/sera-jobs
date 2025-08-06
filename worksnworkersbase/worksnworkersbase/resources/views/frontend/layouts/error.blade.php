<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    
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

    <div class="theme-layout" id="scrollup">

        <!-- END MAIN CONTENT -->
        <div class="main_content">
            @yield('content')
        </div>
        <!-- END MAIN CONTENT -->

    </div>

    <script src="{{ asset('frontend/js/jquery.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('frontend/js/modernizr.js') }}" type="text/javascript"></script>
    <script src="{{ asset('frontend/js/script.js') }}" type="text/javascript"></script>
    <script src="{{ asset('frontend/js/bootstrap.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('frontend/js/wow.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('frontend/js/slick.min.js') }}" type="text/javascript"></script>

    <script>
        var guest = "{{ !Auth::check() }}";
        var login_url = "{{ route('login') }}";
        var verify_email_url = "{{ route('verification.notice') }}";
    </script>

    @yield('scripts')
</body>
</html>
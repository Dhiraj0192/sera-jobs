@extends('frontend.layouts.inner-page-layout')
@section('title', 'Reset Password')
@php
    $page_title = 'Reset Password';
    $breadcrumbs = [
        [
            'title' => 'Home',
            'link' => route('homepage')
        ],
        [
            'title' => 'Reset Password',
            'active' => true
        ]
    ];
@endphp

@section('content')
    <section>
        <div class="block remove-bottom">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="account-popup-area signin-popup-box static">
                            <div class="account-popup">
                                {{-- <span>Lorem ipsum dolor sit amet consectetur adipiscing elit odio duis risus at lobortis ullamcorper</span> --}}
                                <form method="POST" action="{{ route('password.update') }}">
                                    @csrf

                                    <input type="hidden" name="token" value="{{ $token }}">

                                    {{-- <div class="col-md-6">
                                        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ $email ?? old('email') }}" required autocomplete="email" autofocus>
        
                                        @error('email')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div> --}}

                                    <div class="cfield @error('email') border border-danger mb-0 @enderror">
                                        <input type="text" name="email" value="{{ $email ?? old('email') }}" placeholder="Email" readonly />
                                        <i class="la la-user"></i>
                                    </div>
                                    @error('email')
                                        <div class="cfield text-left border-0"><small class="text-danger text-left font-weight-bold">{!! $message !!}</small></div>
                                    @enderror

                                    <div class="cfield @error('password') border border-danger mb-0 @enderror">
                                        <input class="password" type="password" name="password" placeholder="New Password" />
                                        <span class="toggle-password-visibility">
											<i class="la la-eye-slash"></i>
										</span>
                                    </div>
                                    @error('password')
                                        <div class="cfield text-left border-0"><small class="text-danger text-left font-weight-bold">{{ $message }}</small></div>
                                    @enderror

                                    <div class="cfield">
                                        <input class="password" type="password" name="password_confirmation" placeholder="Confirm Password" />
                                        <span class="toggle-password-visibility">
											<i class="la la-eye-slash"></i>
										</span>
                                    </div>

                                    <button class="count-down-btn" type="submit">{{ __('Reset Password') }}</button>
                                </form>
                                <div class="extra-login">
                                    <span>Or</span>
                                    <div class="text-center mt-3">
                                        <a href="{{ route('login') }}">Login</a>
                                    </div>
                                    <div class="text-center mt-3">Don't Have an Account? <a href="{{ route('register') }}">Sign up now</a></div>
                                </div>
                            </div>
                        </div><!-- LOGIN POPUP -->
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('styles')
	<link rel="stylesheet" href="{{ asset('css/custom.css') }}">
@endsection

@section('scripts')
	<script src="{{ asset('js/custom-functionality.js') }}" type="text/javascript"></script>
@endsection
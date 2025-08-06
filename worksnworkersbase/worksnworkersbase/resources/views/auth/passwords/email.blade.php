@extends('frontend.layouts.inner-page-layout')
@section('title', 'Forgot Password')
@php
    $page_title = 'Forgot Password';
    $breadcrumbs = [
        [
            'title' => 'Home',
            'link' => route('homepage')
        ],
        [
            'title' => 'Forgot Password',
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
                                <form method="POST" action="{{ route('password.email') }}">
                                    @csrf

                                    <div class="cfield @error('email') border border-danger mb-0 @enderror">
                                        <input type="text" name="email" value="{{ old('email') }}" placeholder="Email"/>
                                        <i class="la la-user"></i>
                                    </div>
                                    @error('email')
                                        <div class="cfield text-left border-0"><small class="text-danger text-left font-weight-bold">{!! $message !!}</small></div>
                                    @enderror

                                    <button class="count-down-btn" type="submit">{{ __('Send Password Reset Link') }}</button>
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

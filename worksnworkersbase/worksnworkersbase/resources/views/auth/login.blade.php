@extends('frontend.layouts.inner-page-layout')
@section('title', 'Login')
@php
    $page_title = 'Login';
    $breadcrumbs = [
        [
            'title' => 'Home',
            'link' => route('homepage')
        ],
        [
            'title' => 'Login',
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
								<form method="POST" action="{{ route('login') }}">
                                    @csrf

									<div class="cfield @error('email') border border-danger mb-0 @enderror">
										<input type="text" name="email" value="{{ old('email') }}" placeholder="Email"/>
										<i class="la la-user"></i>
									</div>
									@error('email')
                                        <div class="cfield text-left border-0"><small class="text-danger text-left font-weight-bold">{!! $message !!}</small></div>
                                    @enderror

									<div class="cfield @error('password') border border-danger mb-0 @enderror">
										<input class="password" type="password" name="password" placeholder="Password" />
										<span class="toggle-password-visibility">
											<i class="la la-eye-slash"></i>
										</span>
									</div>
									@error('password')
                                        <div class="cfield text-left border-0"><small class="text-danger text-left font-weight-bold">{{ $message }}</small></div>
                                    @enderror

									<p class="remember-label">
										<input id="cb1" type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                                        <label for="cb1">Remember me</label>
									</p>

                                    @if (Route::has('password.request'))
                                        <a href="{{ route('password.request') }}">
                                            {{ __('Forgot password?') }}
                                        </a>
                                    @endif

									<button class="count-down-btn" type="submit">{{ __('Login') }}</button>
								</form>
								<div class="extra-login">
									<span>Or</span>
									{{-- <div class="login-social">
										<a class="fb-login" href="#" title=""><i class="fa fa-facebook"></i></a>
										<a class="tw-login" href="#" title=""><i class="fa fa-twitter"></i></a>
									</div> --}}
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
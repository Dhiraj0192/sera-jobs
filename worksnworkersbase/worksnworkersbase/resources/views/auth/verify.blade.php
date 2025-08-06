@extends('frontend.layouts.inner-page-layout')
@section('title', __('Email Verification'))
@php
    $page_title = __('Email Verification');
    $breadcrumbs = [
        [
            'title' => 'Home',
            'link' => route('homepage')
        ],
        [
            'title' => __('Email Verification'),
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
								<h3 class="float-none">{{ __('Verify Your Email Address') }}</h3>
                                @if (session('resent'))
                                    <div class="alert alert-success" role="alert">
                                        {{ __('A fresh verification link has been sent to your email address.') }}
                                    </div>
                                @endif

                                <p>{{ __('Before proceeding, please check your email for a verification link.') }}</p>
                                <p class="mb-0">{{ __('If you did not receive the email') }},</p>
                                
                                <form class="mt-0" method="POST" action="{{ route('verification.resend') }}">
                                    @csrf
                                    <button type="submit" class="btn float-left">
                                        {{ __('Click here to request another') }}
                                    </button>.
                                </form>
							</div>
						</div><!-- LOGIN POPUP -->
					</div>
				</div>
			</div>
		</div>
	</section>
@endsection

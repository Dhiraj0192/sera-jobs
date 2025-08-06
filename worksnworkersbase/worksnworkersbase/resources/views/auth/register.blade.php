@extends('frontend.layouts.inner-page-layout')
@section('title', 'Register')
@php
    $page_title = 'Register';
    $breadcrumbs = [
        [
            'title' => 'Home',
            'link' => route('homepage')
        ],
        [
            'title' => 'Register',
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
						<div class="account-popup-area signup-popup-box static">
							<div class="account-popup">
								{{-- <h3>Sign Up</h3>
								<span>Lorem ipsum dolor sit amet consectetur adipiscing elit odio duis risus at lobortis ullamcorper</span> --}}
								<div class="select-user">
									<span data-value="Candidate" class="{{ old('account_type') == 'Candidate' ? 'active' : '' }}">Candidate</span>
									<span data-value="Employer" class="{{ old('account_type') == 'Employer' ? 'active' : '' }}">Employer</span>
								</div>
								@error('account_type')
									<div class="cfield border-0"><small class="text-danger text-left font-weight-bold">{{ $message }}</small></div>
								@enderror

								<form method="POST" action="{{ route('register') }}">
                                    @csrf
                                    
                                    <input type="hidden" class="account-type" name="account_type" value="{{ old('account_type') }}">

									<div class="cfield @error('name') border border-danger mb-0 @enderror">
										<input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Full Name" />
										<i class="la la-user"></i>
									</div>
                                    @error('name')
										<div class="cfield text-left border-0"><small class="text-danger text-left font-weight-bold">{{ $message }}</small></div>
                                    @enderror

                                    <div class="cfield @error('email') border border-danger mb-0 @enderror">
										<input type="text" id="email" name="email" value="{{ old('email') }}"  placeholder="Email" />
										<i class="la la-envelope-o"></i>
									</div>
									@error('email')
										<div class="cfield text-left border-0"><small class="text-danger text-left font-weight-bold">{{ $message }}</small></div>
                                    @enderror

                                    <div class="cfield @error('phone') border border-danger mb-0 @enderror">
										<input type="text" id="phone" name="phone" value="{{ old('phone') }}" placeholder="Mobile Number" />
										<i class="la la-mobile"></i>
									</div>
									@error('phone')
										<div class="cfield text-left border-0"><small class="text-danger text-left font-weight-bold">{{ $message }}</small></div>
                                    @enderror
                                    
									<div id="land-line-number-container" class="d-none">
										<div class="cfield @error('land_line_number') border border-danger mb-0 @enderror">
											<input type="text" id="land-line-number" name="land_line_number" value="{{ old('land_line_number') }}" placeholder="Organization Land Line Number" />
											<i class="la la-phone"></i>
										</div>
										@error('land_line_number')
											<div class="cfield text-left border-0"><small class="text-danger text-left font-weight-bold">{{ $message }}</small></div>
										@enderror
									</div>

									<div class="cfield @error('password') border border-danger mb-0 @enderror">
										<input class="password" type="password" name="password" placeholder="Password" />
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

									{{-- <div class="dropdown-field">
										<select data-placeholder="Please Select Specialism" class="chosen">
											<option>Web Development</option>
											<option>Web Designing</option>
											<option>Art & Culture</option>
											<option>Reading & Writing</option>
										</select>
									</div> --}}

                                    <p class="remember-label">
										<input id="cb1" type="checkbox" name="agreement" value="1" {{ old('agreement') ? 'checked' : '' }}>
                                        <label for="cb1">I agree to <a href="javascript:void(0);">terms &amp; Policy</a>.</label>
									</p>
									@error('agreement')
										<div class="cfield text-left border-0"><small class="text-danger text-left font-weight-bold">{{ $message }}</small></div>
                                    @enderror

									<button type="submit">{{ __('Signup') }}</button>
								</form>
								<div class="extra-login">
									<span>Or</span>
									{{-- <div class="login-social">
										<a class="fb-login" href="#" title=""><i class="fa fa-facebook"></i></a>
										<a class="tw-login" href="#" title=""><i class="fa fa-twitter"></i></a>
									</div> --}}
                                    <div class="text-center mt-3">Already have an account? <a href="{{ route('login') }}">Log in</a></div>
								</div>
							</div>
						</div><!-- SIGNUP POPUP -->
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
    <script>
        $(document).ready(function(){
			var name = $('#name');
			var email = $('#email');
			var phone = $('#phone');

			var name_placeholder = $(name).attr("placeholder");
			var email_placeholder = $(email).attr("placeholder");
			var phone_placeholder = $(phone).attr("placeholder");
			
            $('.select-user span').click(function(){
                var account_type = $(this).data('value');
                $('.account-type').val(account_type);
				console.log(account_type);
				switch(account_type) {
					case "Employer":
						$(name).attr("placeholder", "Organization Name");
						$(email).attr("placeholder", "Official Email");
						$(phone).attr("placeholder", "Organization Mobile Number");
						$('#land-line-number-container').removeClass('d-none');
						$('#land-line-number').attr('disabled', false);
					break;
					default:
						$(name).attr("placeholder", name_placeholder);
						$(email).attr("placeholder", email_placeholder);
						$(phone).attr("placeholder", phone_placeholder);
						$('#land-line-number-container').addClass('d-none');
						$('#land-line-number').attr('disabled', true);
				}
            });

			$('.select-user span.active').trigger('click');
        });
    </script>
@endsection
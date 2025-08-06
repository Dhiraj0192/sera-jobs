@extends('admin.layouts.login')

@section('page_title', 'Login')

@section('content')
    <div class="d-flex align-items-center justify-content-center bg-br-primary ht-100v">
        
        <div class="login-wrapper wd-300 wd-xs-350 pd-25 pd-xs-40 bg-white rounded shadow-base">
            <div class="signin-logo tx-center tx-28 tx-bold tx-inverse"><span class="tx-normal">[</span> {{ config('app.name') }} <span class="tx-normal">]</span></div>
            <div class="tx-center mg-b-30">The Admin Template For Perfectionist</div>
            
            <form class="login-form" method="POST" action="{{ url('admin/login') }}">
                @csrf
                <div class="form-group">
                    <input id="email" type="text" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" autocomplete="email" placeholder="Enter your email" autofocus>
                    @error('email')
                        <span class="invalid-feedback">
                            {!! $message !!}
                        </span>
                    @enderror
                </div><!-- form-group -->
                <div class="form-group">
                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" autocomplete="current-password" placeholder="Enter your password">
                    @error('password')
                        <span class="invalid-feedback">
                            {{ $message }}
                        </span>
                    @enderror
                </div>
                <div class="form-group">
                    <label class="ckbox">
                        <input class="toggle-password-visibility" type="checkbox">
                        <span>Show Password</span>
                    </label>
                      
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="tx-info tx-12 d-block mg-t-10">{{ __('Forgot Password?') }}</a>
                    @endif
                </div><!-- form-group -->

                <button type="submit" class="btn btn-info btn-block count-down-btn">Sign In</button>
            </form>
            
            <div class="mg-t-30 tx-center">
                <a href="{{ route('homepage') }}" class="tx-info"><i class="ion-ios-arrow-thin-left"></i> Go to {{ config('app.name') }}</a>
            </div>
        </div><!-- login-wrapper -->

    </div><!-- d-flex -->
@endsection

@section('styles')
	<link rel="stylesheet" href="{{ asset('css/custom.css') }}">
@endsection

@section('scripts')
    <script src="{{ asset('js/custom-functionality.js') }}"></script>
@endsection
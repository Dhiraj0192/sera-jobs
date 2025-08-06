@extends('frontend.layouts.error')
@section('title', __('Not Found'))
@php
    $page_title = __('Not Found');
    $breadcrumbs = [
        [
            'title' => 'Home',
            'link' => route('homepage')
        ],
        [
            'title' => '404',
            'active' => true
        ]
    ];
@endphp

@section('content')
    <section>
        <div class="block no-padding">
            <div class="container fluid">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="main-featured-sec witherror">
                            <ul class="main-slider-sec text-arrows">
                                <li><img src="{{ asset('frontend/images/resource/mslider3.jpg') }}" alt="" /></li>
                                <li><img src="{{ asset('frontend/images/resource/mslider2.jpg') }}" alt="" /></li>
                                <li><img src="{{ asset('frontend/images/resource/mslider1.jpg') }}" alt="" /></li>
                            </ul>
                            <div class="error-sec">
                                <img src="{{ asset('frontend/images/404.png') }}" alt="" />
                                <span>We Are Sorry, Page Not Found</span>
                                <p>Unfortunately the page you were looking for could not be found. It may be temporarily unavailable, moved or no longer exist. Check the Url you entered for any mistakes and try again.</p>

                                <h6><a href="javascript:window.history.back();" title="">Go Back</a></h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

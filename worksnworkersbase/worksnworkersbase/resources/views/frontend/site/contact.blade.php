@extends('frontend.layouts.inner-page-layout')
@section('title', 'Contact')
@php
    $page_title = 'Contact';
    $breadcrumbs = [
        [
            'title' => 'Home',
            'link' => route('homepage')
        ],
        [
            'title' => 'Contact',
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
                        <div class="contact-map">
                            {!! $setting->google_map !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section>
        <div class="block">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 column">
                        <div class="contact-form">
                            <h3>Keep In Touch</h3>
                            <form method="post" action="{{ route('page.contact.submit') }}">
                                @csrf

                                <div class="row">
                                    <div class="col-lg-12">
                                        <span class="pf-title @error('name') text-danger font-weight-bold @enderror">Full Name <span class="text-danger">*</span></span>
                                        <div class="pf-field">
                                            <input type="text" name="name" value="{{ old('name') }}" class="@error('name') border border-danger mb-0 @enderror" />
                                            @error('name')
                                                <div style="margin-bottom: 20px;"><small class="text-danger text-left font-weight-bold">{{ $message }}</small></div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <span class="pf-title @error('email') text-danger font-weight-bold @enderror">Email <span class="text-danger">*</span></span>
                                        <div class="pf-field">
                                            <input type="text" name="email" value="{{ old('email') }}" class="@error('email') border border-danger mb-0 @enderror" />
                                            @error('email')
                                                <div style="margin-bottom: 20px;"><small class="text-danger text-left font-weight-bold">{{ $message }}</small></div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <span class="pf-title @error('phone') text-danger font-weight-bold @enderror">Phone</span>
                                        <div class="pf-field">
                                            <input type="text" name="phone" value="{{ old('phone') }}" class="@error('phone') border border-danger mb-0 @enderror" />
                                            @error('phone')
                                                <div style="margin-bottom: 20px;"><small class="text-danger text-left font-weight-bold">{{ $message }}</small></div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <span class="pf-title @error('subject') text-danger font-weight-bold @enderror">Subject <span class="text-danger">*</span></span>
                                        <div class="pf-field">
                                            <input type="text" name="subject" value="{{ old('subject') }}" class="@error('subject') border border-danger mb-0 @enderror" />
                                            @error('subject')
                                                <div style="margin-bottom: 20px;"><small class="text-danger text-left font-weight-bold">{{ $message }}</small></div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <span class="pf-title @error('message') text-danger font-weight-bold @enderror">Message <span class="text-danger">*</span></span>
                                        <div class="pf-field">
                                            <textarea name="message" class="@error('message') border border-danger mb-0 @enderror">{{ old('message') }}</textarea>
                                            @error('message')
                                                <div style="margin-bottom: 20px;"><small class="text-danger text-left font-weight-bold">{{ $message }}</small></div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <button type="submit">Send</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="col-lg-6 column">
                        <div class="contact-textinfo style2">
                            <h3>{{ $setting->site_name }}</h3>
                            <ul>
                                @if (!empty($setting->location))
                                    <li><i class="la la-map-marker"></i><span>{{ $setting->location }} </span></li>
                                @endif
                                @if (!empty($setting->phone))
                                    <li><i class="la la-phone"></i><span>Call Us : <a href="tel:{{ $setting->phone }}">{{ $setting->phone }}</a></span></li>
                                @endif
                                @if (!empty($setting->mobile))
                                    <li><i class="la la-mobile"></i><span>Call Us : <a href="tel:{{ $setting->mobile }}">{{ $setting->mobile }}</a></span></li>
                                @endif
                                @if (!empty($setting->default_email_address))
                                    <li><i class="la la-envelope-o"></i><span>Email : <a href="mailto:{{ $setting->default_email_address }}">{{ $setting->default_email_address }}</a></span></li>
                                @endif
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

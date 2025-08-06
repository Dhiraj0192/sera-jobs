@extends('admin.layouts.app')

@section('page_title', 'Edit Settings')

@php
    $breadcrumbs = [
        [
            'title' => 'Dashboard',
            'link' => route('admin.dashboard')
        ],
        [
            'title' => 'Settings',
            'active' => true
        ]
    ];
@endphp

@section('content')
    <div class="pd-x-20 pd-sm-x-30 pd-t-20 pd-sm-t-30">
        <div class="row">
            <div class="col-lg-6">
                <h4 class="tx-gray-800 mg-b-5">Settings</h4>
            </div>
            <div class="col-lg-6 text-right">
                <a href="javascript:void(0)" class="btn btn-light" onclick="goBack('{{ route('admin.dashboard') }}')"><i class="ion-android-arrow-back"></i> Back</a>
            </div>
        </div>
    </div>

    <div class="br-pagebody">
        <div class="br-section-wrapper">
                {{-- <h6 class="tx-gray-800 tx-uppercase tx-bold tx-14 mg-b-10 mg-b-30">Page Details</h6> --}}
                {{-- <p class="mg-b-30 tx-gray-600">A form with a label on top of each form control.</p> --}}
                
                <div class="row mg-b-25">
                    <div class="col-md-3">
                        <div class="tile p-0">
                            <ul class="nav flex-column nav-tabs user-tabs">
                                <li class="nav-item"><a class="nav-link active" href="#site-details" data-toggle="tab" aria-expanded="true">Site Details</a></li>
                                <li class="nav-item"><a class="nav-link" href="#contact-details" data-toggle="tab" aria-expanded="false">Contact Details</a></li>
                                <li class="nav-item"><a class="nav-link" href="#social-links" data-toggle="tab" aria-expanded="false">Social Links</a></li>
                                <li class="nav-item"><a class="nav-link" href="#seo-details" data-toggle="tab" aria-expanded="false">SEO Details</a></li>
                                <li class="nav-item"><a class="nav-link" href="#financial-settings" data-toggle="tab" aria-expanded="false">Financial</a></li>
                                <li class="nav-item"><a class="nav-link" href="#google-tag-manager" data-toggle="tab" aria-expanded="false">Google Tag Manager</a></li>
                            </ul>
                        </div>
                    </div>

                    <div class="col-md-9">
                        <form action="{{ route('admin.settings.update', $setting->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PATCH')

                            <div class="tab-content">
                                <div class="tab-pane active" id="site-details" aria-expanded="true">
                                    <h6 class="tx-gray-800 tx-uppercase tx-bold tx-14 mg-b-10 mg-b-30">Site Details</h6>

                                    <div class="row">
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label class="form-control-label">Site Name: <span class="tx-danger">*</span></label>
                                                <input class="form-control @error('site_name') is-invalid @enderror" type="text" name="site_name" value="{{ old('site_name', $setting->site_name) }}" placeholder="Enter Site Name">
                                                @error('site_name')
                                                    <p class="invalid-feedback">{{ $message }}</p>
                                                @enderror
                                            </div>
                                        </div><!-- col-4 -->

                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label class="form-control-label">Site Title: <span class="tx-danger">*</span></label>
                                                <input class="form-control @error('site_title') is-invalid @enderror" type="text" name="site_title" value="{{ old('site_title', $setting->site_title) }}" placeholder="Enter Site Title">
                                                @error('site_title')
                                                    <p class="invalid-feedback">{{ $message }}</p>
                                                @enderror
                                            </div>
                                        </div><!-- col-4 -->
                                        
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label class="form-control-label">Email: <span class="tx-danger">*</span></label>
                                                <input class="form-control @error('default_email_address') is-invalid @enderror" type="text" name="default_email_address" value="{{ old('default_email_address', $setting->default_email_address) }}" placeholder="Enter Email">
                                                @error('default_email_address')
                                                    <p class="invalid-feedback">{{ $message }}</p>
                                                @enderror
                                            </div>
                                        </div><!-- col-4 -->

                                        <div class="w-100"></div>

                                        <div class="col-lg-4 mg-t-40 mg-lg-t-0">
                                            <div class="form-group">
                                                <label class="form-control-label w-100">Site logo:</label>
                                                
                                                <label class="custom-file">
                                                    <input type="file" name="site_logo" id="file" class="custom-file-input form-control @error('site_logo') is-invalid @enderror">
                                                    <span class="custom-file-control"></span>
                                                    @error('site_logo')
                                                        <p class="invalid-feedback">{{ $message }}</p>
                                                    @enderror
                                                </label>
                                            </div>
                                            <img width="100" src="{{ $setting->site_logo_path }}" alt="logo">
                                        </div>
                                        
                                        <div class="col-lg-4 mg-t-40 mg-lg-t-0">
                                            <div class="form-group">
                                                <label class="form-control-label w-100">Site Favicon:</label>
                                                
                                                <label class="custom-file">
                                                    <input type="file" name="site_favicon" id="file" class="custom-file-input form-control @error('site_favicon') is-invalid @enderror">
                                                    <span class="custom-file-control"></span>
                                                    @error('site_favicon')
                                                        <p class="invalid-feedback">{{ $message }}</p>
                                                    @enderror
                                                </label>
                                            </div>
                                            <img width="100" src="{{ $setting->site_favicon_path }}" alt="logo">
                                        </div>

                                        <div class="w-100"></div>

                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label class="form-control-label">Footer Copyright Text: <span class="tx-danger">*</span></label>
                                                <input class="form-control @error('footer_copyright_text') is-invalid @enderror" type="text" name="footer_copyright_text" value="{{ old('footer_copyright_text', $setting->footer_copyright_text) }}" placeholder="Enter Footer Copyright Text">
                                                @error('footer_copyright_text')
                                                    <p class="invalid-feedback">{{ $message }}</p>
                                                @enderror
                                            </div>
                                        </div><!-- col-4 -->
                                    </div>
                                </div>
                                <div class="tab-pane" id="contact-details" aria-expanded="false">
                                    <h6 class="tx-gray-800 tx-uppercase tx-bold tx-14 mg-b-10 mg-b-30">Contact Details</h6>

                                    <div class="row">
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label class="form-control-label">Location: <span class="tx-danger">*</span></label>
                                                <input class="form-control @error('location') is-invalid @enderror" type="text" name="location" value="{{ old('location', $setting->location) }}" placeholder="Enter Location">
                                                @error('location')
                                                    <p class="invalid-feedback">{{ $message }}</p>
                                                @enderror
                                            </div>
                                        </div><!-- col-4 -->

                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label class="form-control-label">Phone: <span class="tx-danger">*</span></label>
                                                <input class="form-control @error('phone') is-invalid @enderror" type="text" name="phone" value="{{ old('phone', $setting->phone) }}" placeholder="Enter Phone">
                                                @error('phone')
                                                    <p class="invalid-feedback">{{ $message }}</p>
                                                @enderror
                                            </div>
                                        </div><!-- col-4 -->

                                        <div class="w-100"></div>

                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label class="form-control-label">Email: <span class="tx-danger">*</span></label>
                                                <input class="form-control @error('email') is-invalid @enderror" type="text" name="email" value="{{ old('email', $setting->email) }}" placeholder="Enter Email">
                                                @error('email')
                                                    <p class="invalid-feedback">{{ $message }}</p>
                                                @enderror
                                            </div>
                                        </div><!-- col-4 -->

                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label class="form-control-label">Google Map: <span class="tx-danger">*</span></label>
                                                <input class="form-control @error('google_map') is-invalid @enderror" type="text" name="google_map" value="{{ old('google_map', $setting->google_map) }}" placeholder="Enter Google Map Url">
                                                @error('google_map')
                                                    <p class="invalid-feedback">{{ $message }}</p>
                                                @enderror
                                            </div>
                                        </div><!-- col-4 -->
                                    </div>

                                    <h6 class="tx-gray-800 tx-uppercase tx-bold tx-14 mg-b-10 mg-b-30 mg-t-30">Messaging Details</h6>

                                    <div class="row">
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label class="form-control-label">Facebook Page ID: <span class="tx-danger">*</span></label>
                                                <input class="form-control @error('fb_id') is-invalid @enderror" type="text" name="fb_id" value="{{ old('fb_id', $setting->fb_id) }}" placeholder="Enter Facebook Page ID">
                                                @error('fb_id')
                                                    <p class="invalid-feedback">{{ $message }}</p>
                                                @enderror
                                            </div>
                                        </div><!-- col-4 -->

                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label class="form-control-label">Mobile: <span class="tx-danger">*</span></label>
                                                <input class="form-control @error('mobile') is-invalid @enderror" type="text" name="mobile" value="{{ old('mobile', $setting->mobile) }}" placeholder="Enter Mobile Number">
                                                @error('mobile')
                                                    <p class="invalid-feedback">{{ $message }}</p>
                                                @enderror
                                            </div>
                                        </div><!-- col-4 -->

                                        <div class="w-100"></div>

                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label class="form-control-label">Viber Number: <span class="tx-danger">*</span></label>
                                                <input class="form-control @error('viber_number') is-invalid @enderror" type="text" name="viber_number" value="{{ old('viber_number', $setting->viber_number) }}" placeholder="Enter Viber Number">
                                                @error('viber_number')
                                                    <p class="invalid-feedback">{{ $message }}</p>
                                                @enderror
                                            </div>
                                        </div><!-- col-4 -->

                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label class="form-control-label">WhatsApp Number: <span class="tx-danger">*</span></label>
                                                <input class="form-control @error('whatsApp_number') is-invalid @enderror" type="text" name="whatsApp_number" value="{{ old('whatsApp_number', $setting->whatsApp_number) }}" placeholder="Enter WhatsApp Number">
                                                @error('whatsApp_number')
                                                    <p class="invalid-feedback">{{ $message }}</p>
                                                @enderror
                                            </div>
                                        </div><!-- col-4 -->
                                    </div>
                                </div>
                                <div class="tab-pane" id="social-links" aria-expanded="false">
                                    <h6 class="tx-gray-800 tx-uppercase tx-bold tx-14 mg-b-10 mg-b-30">Social Links</h6>

                                    <div class="row">
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label class="form-control-label">Facebook: <span class="tx-danger">*</span></label>
                                                <input class="form-control @error('social_facebook') is-invalid @enderror" type="text" name="social_facebook" value="{{ old('social_facebook', $setting->social_facebook) }}" placeholder="Enter Facebook Url">
                                                @error('social_facebook')
                                                    <p class="invalid-feedback">{{ $message }}</p>
                                                @enderror
                                            </div>
                                        </div><!-- col-4 -->

                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label class="form-control-label">Twitter: <span class="tx-danger">*</span></label>
                                                <input class="form-control @error('social_twitter') is-invalid @enderror" type="text" name="social_twitter" value="{{ old('social_twitter', $setting->social_twitter) }}" placeholder="Enter Twitter Url">
                                                @error('social_twitter')
                                                    <p class="invalid-feedback">{{ $message }}</p>
                                                @enderror
                                            </div>
                                        </div><!-- col-4 -->

                                        <div class="w-100"></div>

                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label class="form-control-label">Instagram: <span class="tx-danger">*</span></label>
                                                <input class="form-control @error('social_instagram') is-invalid @enderror" type="text" name="social_instagram" value="{{ old('social_instagram', $setting->social_instagram) }}" placeholder="Enter Instagram Url">
                                                @error('social_instagram')
                                                    <p class="invalid-feedback">{{ $message }}</p>
                                                @enderror
                                            </div>
                                        </div><!-- col-4 -->

                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label class="form-control-label">Linkedin: <span class="tx-danger">*</span></label>
                                                <input class="form-control @error('social_linkedin') is-invalid @enderror" type="text" name="social_linkedin" value="{{ old('social_linkedin', $setting->social_linkedin) }}" placeholder="Enter Linkedin Url">
                                                @error('social_linkedin')
                                                    <p class="invalid-feedback">{{ $message }}</p>
                                                @enderror
                                            </div>
                                        </div><!-- col-4 -->
                                    </div>
                                </div>
                                <div class="tab-pane" id="seo-details" aria-expanded="false">
                                    <h6 class="tx-gray-800 tx-uppercase tx-bold tx-14 mg-b-10 mg-b-30">SEO Links</h6>

                                    <div class="row">
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label class="form-control-label">Site Meta Keyword: <span class="tx-danger">*</span></label>
                                                <input class="form-control @error('seo_meta_keyword') is-invalid @enderror" type="text" name="seo_meta_keyword" value="{{ old('seo_meta_keyword', $setting->seo_meta_keyword) }}" placeholder="Enter Meta Keyword">
                                                @error('seo_meta_keyword')
                                                    <p class="invalid-feedback">{{ $message }}</p>
                                                @enderror
                                            </div>
                                        </div><!-- col-4 -->

                                        <div class="w-100"></div>

                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label class="form-control-label">Site Meta Description: <span class="tx-danger">*</span></label>
                                                <textarea name="seo_meta_description" id="seo_meta_description" class="form-control @error('seo_meta_description') is-invalid @enderror" cols="30" rows="10" placeholder="Site Meta Description">{{ old('seo_meta_description', $setting->seo_meta_description) }}</textarea>
                                                @error('seo_meta_description')
                                                    <p class="invalid-feedback">{{ $message }}</p>
                                                @enderror
                                            </div>
                                        </div><!-- col-4 -->
                                    </div>
                                </div>
                                <!-- Financial Settings -->
                                <div class="tab-pane" id="financial-settings" aria-expanded="false">
                                    <h6 class="tx-gray-800 tx-uppercase tx-bold tx-14 mg-b-10 mg-b-30">Financial Settings</h6>

                                    <div class="row">
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label class="form-control-label">Vat(%): <span class="tx-danger">*</span></label>
                                                <input class="form-control @error('vat') is-invalid @enderror" type="text" name="vat" value="{{ old('vat', $setting->vat) }}" placeholder="Enter Vat%">
                                                @error('vat')
                                                    <p class="invalid-feedback">{{ $message }}</p>
                                                @enderror
                                            </div>
                                        </div><!-- col-4 -->
                                    </div>
                                </div>
                                <!-- /Financial Settings -->
                                <!-- Google Tag Manager -->
                                <div class="tab-pane" id="google-tag-manager" aria-expanded="false">
                                    <h6 class="tx-gray-800 tx-uppercase tx-bold tx-14 mg-b-10 mg-b-30">Google Tag Manager</h6>

                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <label class="form-control-label">Head: <span class="tx-danger">*</span></label>
                                                <textarea name="google_tag_manager_head" id="google_tag_manager_head" class="form-control @error('google_tag_manager_head') is-invalid @enderror" cols="30" rows="10" placeholder="Code For Head Section">{{ old('google_tag_manager_head', $setting->google_tag_manager_head) }}</textarea>
                                                @error('google_tag_manager_head')
                                                    <p class="invalid-feedback">{{ $message }}</p>
                                                @enderror
                                            </div>
                                        </div><!-- col-12 -->

                                        <div class="w-100"></div>

                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <label class="form-control-label">Body: <span class="tx-danger">*</span></label>
                                                <textarea name="google_tag_manager_body" id="google_tag_manager_body" class="form-control @error('google_tag_manager_body') is-invalid @enderror" cols="30" rows="10" placeholder="Code For Body Section">{{ old('google_tag_manager_body', $setting->google_tag_manager_body) }}</textarea>
                                                @error('google_tag_manager_body')
                                                    <p class="invalid-feedback">{{ $message }}</p>
                                                @enderror
                                            </div>
                                        </div><!-- col-12 -->
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-info">Update</button>
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Cancel</a>
                        </form>
                    </div>
                </div><!-- row -->
                
                
        </div><!-- br-section-wrapper -->
    </div><!-- br-pagebody -->
@endsection

@section('styles')
    <link href="{{ asset('admin/lib/select2/css/select2.min.css') }}" rel="stylesheet">
@endsection

@section('scripts')
    <script src="{{ asset('admin/lib/select2/js/select2.min.js') }}"></script>

    <script type="text/javascript">
        $(function() {
            $("input:file").change(function (){
                var fileName = $(this).val().split('\\').pop();
                $(this).next('.custom-file-control').html(fileName)
                // $(".custom-file-control").html(fileName);
            });
        });
    </script>
@endsection

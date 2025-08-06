@extends('frontend.layouts.job-layout')
@section('title', $job->title)
@section('job_title', $job->title)

@section('meta_content')
    <meta property="og:url"           content="{{ route('job.show', $job->slug) }}" />
    <meta property="og:type"          content="website" />
    <meta property="og:title"         content="{{ $job->title }}" />
    <meta property="og:description"   content="{{ $setting->site_title }} | Job Search & Recruitment." />
    <meta property="og:image"         content="{{ $job->employer->image_path }}" />
@endsection

@section('content')
    <section>
        <div class="block pt-0">
            <div class="continer-fluid background-gray" style="padding-top: 60px;">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12 column">
                            <div class="job-single-sec style3">
                                <div class="job-head-wide background-gray">
                                    <div class="row">
                                        <div class="col-lg-8">
                                            <div class="job-single-head3">
                                                <div class="job-thumb">
                                                    <img src="{{ $job->employer->image_thumb_path }}" class="img-fluid" alt="" />
                                                    {{-- <span>{{ $job->vacant_post }} Open Position</span> --}}
                                                </div>
                                                <div class="job-single-info3">
                                                    <h3>{{ $job->title }}</h3>
                                                    <div class="job-title-sec">
                                                        <span>{{ $job->employer->name }}</span>
                                                    </div>
                                                    <span><i class="la la-map-marker"></i>{{ $job->location }}</span><span class="job-is ft">{{ $job->job_type }}</span>
                                                    <ul class="tags-jobs">
                                                        <li><i class="la la-sort-numeric-asc"></i> Vacancy {{ $job->vacant_post }}</li>
                                                        <li><i class="la la-clock-o"></i> Apply Before: {{ date('D, F j, Y', strtotime($job->deadline . '+1 day')) }}</li>
                                                        <li><i class="la la-eye"></i> Views {{ $job->views }}</li>
                                                    </ul>
                                                </div>
                                            </div><!-- Job Head -->
                                        </div>
                                        <div class="col-lg-4">
                                            @if ($job->deadline >= date('Y-m-d') && (!Auth::check() || Auth::user()->isCandidate()))
                                                @if (!$appliedToJob)
                                                    <a class="apply-thisjob apply-thisjob-now" href="javascript:void(0)" title="" data-cvUploaded="{{ $cvUploaded }}"><i class="la la-paper-plane"></i>Apply for job</a>

                                                    <small class="cv-required d-none text-danger">You must upload your cv before applying to jobs.</small>

                                                    @if (Auth::check() && Auth::user()->isCandidate())
                                                        <div class="apply-alternative pt-1">
                                                            {{-- <a href="#" title=""><i class="la la-heart-o"></i> Shortlist</a> --}}
                                                            <a class="btn-upload-cv d-none" href="{{ route('candidate.cv.index') }}" title=""><i class="la la-upload"></i>Upload your cv</a>
                                                        </div>
                                                    @endif
                                                @else
                                                    <p class="text-success">You have applied to this job.</p>
                                                @endif
                                                <div class="apply-alternative pt-1">
                                                    <a class="add_wishlist add-to-wishlist {{ $addedToShortlist ? 'd-none' : '' }} toggle-wishlist-product" href="javascript:void(0)" data-action="{{ route('job.toggle-shortlist', $job->id) }}" title="Add to shortlist"><i class="la la-heart-o"></i> Add to Wishlist</a>
                                                    <a class="add_wishlist remove-from-wishlist {{ $addedToShortlist ? '' : 'd-none' }} toggle-wishlist-product" href="javascript:void(0)" data-action="{{ route('job.toggle-shortlist', $job->id) }}" title="Remove from shortlist"><i class="la la-heart-o"></i> Remove from Wishlist</a>
                                                </div>
                                            @endif

                                            <div class="row view-company-profile">
                                                <div class="col-12 pt-2">
                                                    <a class="" href="{{ route('company.show', $job->employer->id) }}"><i class="la la-globe"></i> View Company Profile</a>
                                                </div>
                                            </div>

                                            {{-- <div class="apply-alternative pt-0">
                                                <a class="add_wishlist add-to-wishlist {{ $addedToShortlist ? 'd-none' : '' }} toggle-wishlist-product" href="javascript:void(0)" data-action="{{ route('job.toggle-shortlist', $job->id) }}" title="Add to shortlist"><i class="la la-heart-o"></i> Shortlist</a>
                                                <a class="add_wishlist remove-from-wishlist {{ $addedToShortlist ? '' : 'd-none' }} toggle-wishlist-product" href="javascript:void(0)" data-action="{{ route('job.toggle-shortlist', $job->id) }}" title="Remove from shortlist"><i class="la la-heart-o"></i> Remove from Shortlist</a>
                                            </div> --}}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div> <!-- continer-fluid -->
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 column">
                        <div class="job-single-sec style3">
                            {{-- <div class="job-head-wide background-gray">
                                <div class="row">
                                    <div class="col-lg-8">
                                        <div class="job-single-head3">
                                            <div class="job-thumb"> <img src="{{ $job->employer->image_thumb_path }}" class="img-fluid" alt="" /><span>{{ $job->vacant_post }} Open Position</span> </div>
                                            <div class="job-single-info3">
                                                <h3>{{ $job->title }}</h3>
                                                <div class="job-title-sec">
                                                <span>{{ $job->employer->name }}</span>
                                            </div>
                                                <span><i class="la la-map-marker"></i>{{ $job->location }}</span><span class="job-is ft">{{ $job->job_type }}</span>
                                                <ul class="tags-jobs">
                                                    <li><i class="la la-sort-numeric-asc"></i> Vacancy {{ $job->vacant_post }}</li>
                                                    <li><i class="la la-clock-o"></i> Apply Before: {{ date('D, F j, Y', strtotime($job->deadline . '+1 day')) }}</li>
                                                    <li><i class="la la-eye"></i> Views {{ $job->views }}</li>
                                                </ul>
                                            </div>
                                        </div><!-- Job Head -->
                                    </div>
                                    <div class="col-lg-4">
                                        @if ($job->deadline >= date('Y-m-d') && (!Auth::check() || Auth::user()->isCandidate()))
                                            @if (!$appliedToJob)
                                                <a class="apply-thisjob apply-thisjob-now" href="javascript:void(0)" title="" data-cvUploaded="{{ $cvUploaded }}"><i class="la la-paper-plane"></i>Apply for job</a>

                                                <small class="cv-required d-none text-danger">You must upload your cv before applying to jobs.</small>

                                                @if (Auth::check() && Auth::user()->isCandidate())
                                                    <div class="apply-alternative pt-1">
                                                        <a class="btn-upload-cv d-none" href="{{ route('candidate.cv.index') }}" title=""><i class="la la-upload"></i>Upload your cv</a>
                                                    </div>
                                                @endif
                                            @else
                                                <p class="text-success">You have applied to this job.</p>
                                            @endif
                                            <div class="apply-alternative pt-1">
                                                <a class="add_wishlist add-to-wishlist {{ $addedToShortlist ? 'd-none' : '' }} toggle-wishlist-product" href="javascript:void(0)" data-action="{{ route('job.toggle-shortlist', $job->id) }}" title="Add to shortlist"><i class="la la-heart-o"></i> Shortlist</a>
                                                <a class="add_wishlist remove-from-wishlist {{ $addedToShortlist ? '' : 'd-none' }} toggle-wishlist-product" href="javascript:void(0)" data-action="{{ route('job.toggle-shortlist', $job->id) }}" title="Remove from shortlist"><i class="la la-heart-o"></i> Remove from Shortlist</a>
                                            </div>
                                        @endif

                                        <div class="row view-company-profile">
                                            <div class="col-12 pt-2">
                                                <a class="" href="javascript:void(0)"><i class="la la-globe"></i> View Company Profile</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div> --}}
                            <div class="job-wide-devider">
                                <div class="row">
                                    <div class="col-lg-8 column">
                                        <div class="job-overview">
                                            <h3>Job Summary</h3>
                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <ul class="border-0">
                                                        <li><i class="la la-sort-numeric-asc"></i><h3>No. of Vacancy</h3><span>{{ $job->vacant_post }}</span></li>
                                                        <li><i class="la la-file-text"></i><h3>Applications</h3><span>{{ $totalApplication }}</span></li>
                                                        <li><i class="la la-sort-numeric-asc"></i><h3>Job Type</h3><span>{{ $job->job_type }}</span></li>
                                                        <li><i class="la la-money"></i><h3>Offerd Salary</h3>
                                                            @if ($job->salary_negotiable == 1)
                                                                <span>Negotiable</span>
                                                            @else
                                                                <span>NPR. {{ number_format($job->min_salary, 0, '.', ',') }} - NPR. {{ number_format($job->max_salary, 0, '.', ',') }}</span>
                                                            @endif
                                                        </li>
                                                        <li><i class="la la-genderless"></i><h3>Gender</h3><span>{{ $job ->gender }}</span></li>
                                                        <li><i class="la la-thumb-tack"></i><h3>Career Level</h3><span>{{ $job ->job_level }}</span></li>
                                                        <li><i class="la la-industry"></i><h3>Industry</h3><span>{{ $job->category->name }}</span></li>
                                                        <li><i class="la la-shield"></i><h3>Experience</h3><span>{{ $job->experience }} Months</span></li>
                                                        <li><i class="la la-location-arrow"></i><h3>Location</h3><span>{{ $job->location }}</span></li>
                                                        <li><i class="la la-calendar"></i><h3>Apply Before</h3><span>{{ date('F j, Y', strtotime($job->deadline . '+1 day')) }}</span></li>
                                                        <li><i class="la la-graduation-cap "></i><h3>Qualification</h3><span>{{ $job->qualification }}</span></li>
                                                        <li><i class="la la-calendar "></i><h3>Post Date</h3><span>{{ date('F j, Y', strtotime($job->created_at)) }}</span></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="job-details bg-light custom-margin-padding custom-job-details">
                                            <h3>Job Description</h3>
                                            {{-- {!! $job->description !!} --}}
                                            {{-- <h3>Deadline</h3>
                                            @php
                                                $expiry_status = '';
                                                if(date('Y-m-d') > $job->deadline){
                                                    $expiry_status = '<span class="badge badge-pill badge-danger text-white"> &nbsp; Expired &nbsp; </span>';
                                                }
                                            @endphp
                                            <p>{{ date('F j, Y', strtotime($job->deadline)) }} {!! $expiry_status !!}</p> --}}
                                            <div class="border-title border border-dark my-1 p-0">
                                                {!! $job->description !!}
                                            </div>
                                            @if (!empty($job->job_specification))
                                                <h3>Job Specification</h3>
                                                <div class="border-title border border-dark my-1 p-0">
                                                    {!! $job->job_specification !!}
                                                </div>
                                            @endif
                                            
                                            <div id="scroll-here-while-applying" class="row py-2">
                                                @if ($job->deadline >= date('Y-m-d') && (!Auth::check() || Auth::user()->isCandidate()))
                                                    <div class="col-lg">
                                                        @if (!$appliedToJob)
                                                            <a class="apply-thisjob-now btn btn-orange" href="javascript:void(0)" title="" data-cvUploaded="{{ $cvUploaded }}"><i class="la la-paper-plane"></i>Apply Now</a>

                                                            <div class="clearfix"></div>

                                                            <small class="cv-required d-none text-danger">You must upload your cv before applying to jobs.</small>
                                                        @else
                                                            <p class="text-success">You have applied to this job.</p>
                                                        @endif
                                                    </div>
                                                    <div class="col-lg text-center">
                                                        @if (Auth::check() && Auth::user()->isCandidate())
                                                            <div class="apply-alternatives">
                                                                {{-- <a href="#" title=""><i class="la la-heart-o"></i> Shortlist</a> --}}
                                                                <a class="btn btn-danger btn-upload-cv d-none" href="{{ route('candidate.cv.index') }}" title=""><i class="la la-upload"></i>Upload your cv</a>
                                                            </div>
                                                        @endif
                                                    </div>
                                                    {{-- <div class="col-lg">
                                                        <div class="apply-alternative pt-0">
                                                            <a class="btn add_wishlist add-to-wishlist {{ $addedToShortlist ? 'd-none' : '' }} toggle-wishlist-product" href="javascript:void(0)" data-action="{{ route('job.toggle-shortlist', $job->id) }}" title="Add to shortlist"><i class="la la-heart-o"></i> Shortlist</a>
                                                            <a class="btn add_wishlist remove-from-wishlist {{ $addedToShortlist ? '' : 'd-none' }} toggle-wishlist-product" href="javascript:void(0)" data-action="{{ route('job.toggle-shortlist', $job->id) }}" title="Remove from shortlist"><i class="la la-heart-o"></i> Remove from Shortlist</a>
                                                        </div>
                                                    </div> --}}
                                                @endif
                                                
                                                <div class="col-lg">
                                                    <div class="share-bar">
                                                        <span class="pt-1 float-lg-right">
                                                            <!-- Load Facebook SDK for JavaScript -->
                                                            <div id="fb-root"></div>
                                                            <script async defer crossorigin="anonymous" src="https://connect.facebook.net/en_US/sdk.js#xfbml=1&version=v9.0&appId=254251795907001&autoLogAppEvents=1" nonce="K87U59oy"></script>
                        
                                                            <!-- Your share button code -->
                                                            <div class="fb-share-button" data-href="{{ route('job.show', $job->slug) }}" data-layout="button">
                                                            </div>
            
                                                            {{-- Twitter tweet button --}}
                                                            <a href="https://twitter.com/share?ref_src=twsrc%5Etfw" class="twitter-share-button" data-show-count="false" target="_blank">
                                                                <i class="ion-social-twitter"></i> Tweet
                                                            </a>
                                                            <script async src="https://platform.twitter.com/widgets.js" charset="utf-8"></script>

                                                            {{-- Linkedin share button --}}
                                                            <a class="share-linkedin-btn" href="https://www.linkedin.com/shareArticle?mini=true&url={{ route('job.show', $job->slug) }}&title={{ $job->title }}&summary=Job%20vacancy%20for%20{{ $job->title }}&source={{ config('app.name') }}" onclick="window.open(this.href, 'mywin', 'left=20,top=20,width=500,height=500,toolbar=1,resizable=0'); return false;" >
                                                                <img src="{{ asset('frontend/images/linkedin-share.jpg') }}" alt="" width="54" height="20" />
                                                                {{-- <button class="share-linkedin-btn">
                                                                    <i class="la la-linkedin-square"></i> share
                                                                </button> --}}
                                                            </a>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        {{-- <div class="share-bar">
                                            <span>Share</span>
                                            <a href="#" title="" class="share-fb"><i class="fa fa-facebook"></i></a>
                                            <a href="#" title="" class="share-twitter"><i class="fa fa-twitter"></i></a>

                                            <span class="pt-1">
                                                <!-- Load Facebook SDK for JavaScript -->
                                                <div id="fb-root"></div>
                                                <script async defer crossorigin="anonymous" src="https://connect.facebook.net/en_US/sdk.js#xfbml=1&version=v9.0&appId=254251795907001&autoLogAppEvents=1" nonce="K87U59oy"></script>
            
                                                <!-- Your share button code -->
                                                <div class="fb-share-button" data-href="{{ route('job.show', $job->slug) }}" data-layout="button">
                                                </div>

                                                <!-- Twitter tweet button -->
                                                <a href="https://twitter.com/share?ref_src=twsrc%5Etfw" class="twitter-share-button" data-show-count="false" target="_blank">
                                                    <i class="ion-social-twitter"></i> Tweet
                                                </a>
                                                <script async src="https://platform.twitter.com/widgets.js" charset="utf-8"></script>
                                            </span>
                                        </div> --}}
                                        {{-- <div id="apply-for-job" class="extra-job-info">
                                            <span><i class="la la-clock-o"></i><strong>{{ CommonHelper::time_elapsed_string($job->created_at) }}</strong></span>
                                            <span><i class="la la-file-text"></i><strong>{{ $totalApplication }}</strong> Applications</span>
                                            <span><i class="la la-eye"></i><strong>{{ $job->views }}</strong> Views</span>
                                        </div> --}}

                                        <div id="job-application-div" class="quick-form-job py-3 d-none">
                                            <h3>Apply for this job.</h3>
                                            <form id="job-application-form" action="{{ route('job.apply', $job->id) }}" enctype="multipart/form-data" method="POST">
                                                @csrf

                                                <textarea name="cover_letter" class="form-control" placeholder="Cover letter (Optional)">{{ old('cover_letter') }}</textarea>
                                                
                                                <div class="extra-login mt-4">
                                                    <span>Or</span>
                                                </div>

                                                <div class="row">
                                                    <div class="col-lg-12">
                                                        <div class="input-group mb-3 mt-4">
                                                            <div class="custom-file">
                                                                <input type="file" name="cover_letter_file" class="custom-file-input" id="inputGroupFile01">
                                                                <label class="custom-file-label @error('cover_letter_file') border border-danger mb-0 @enderror" for="inputGroupFile01">Choose file</label>
                                                            </div>
                                                        </div>
                                                        <small class="form-text text-muted">Accepted formats: doc</small>
            
                                                        @error('cover_letter_file')
                                                            <div style="margin-bottom: 20px;"><small class="text-danger text-left font-weight-bold">{{ $message }}</small></div>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <div class="col-lg-12 pl-0 mt-4">
                                                    <div class="browse-all-cat text-left mt-0">
                                                        <a href="javascript:void(0)" onclick="document.getElementById('job-application-form').submit();" title="">Apply</a>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>

                                        {{-- @if (!$recentJobs->isEmpty())
                                            <div class="recent-jobs">
                                                <h3>Recent Jobs</h3>
                                                <div class="job-list-modern">
                                                    <div class="job-listings-sec no-border">
                                                        @foreach ($recentJobs as $recentJob)
                                                            <div class="job-listing wtabs">
                                                                <div class="job-title-sec">
                                                                    <div class="c-logo px-4"> <img src="{{ $recentJob->employer->image_thumb_path }}" alt="" /> </div>
                                                                    <h3><a href="{{ route('job.show', $recentJob->slug) }}" title="">{{ $recentJob->title }}</a></h3>
                                                                    <span>{{ $recentJob->employer->name }}</span>
                                                                    <div class="job-lctn"><i class="la la-map-marker"></i>{{ $recentJob->location }}</div>
                                                                </div>
                                                                <div class="job-style-bx">
                                                                    <span class="job-is ft">{{ $recentJob->job_type }}</span>
                                                                    <i>{{ CommonHelper::time_elapsed_string($recentJob->created_at) }}</i>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                        @endif --}}
                                    </div>
                                    <div class="col-lg-4 column">
                                        @if (!$similarJobs->isEmpty())
                                            <div class="job-overview">
                                                <h3>Similar Jobs</h3>
                                                <div class="job-list-modern">
                                                    <div class="job-listings-sec">
                                                        @foreach ($similarJobs as $similarJob)
                                                            <div class="job-listing wtabs slide-up-effect">
                                                                <div class="job-title-sec">
                                                                    <div class="c-logo px-4"> <img src="{{ $similarJob->employer->image_thumb_path }}" alt="" /> </div>
                                                                    <h3><a href="{{ route('job.show', $similarJob->slug) }}" title="">{{ $similarJob->title }}</a></h3>
                                                                    <span>{{ $similarJob->employer->name }}</span>
                                                                    <div class="job-lctn"><i class="la la-map-marker"></i>{{ $similarJob->location }}</div>
                                                                </div>
                                                                <div class="job-style-bx pt-0">
                                                                    {{-- <span class="job-is ft">{{ $similarJob->job_type }}</span> --}}
                                                                    <a class="btn-view-job import-job-grid-btn-style mt-0" href="{{ route('job.show', $similarJob->slug) }}" title="">View Job</a>
                                                                    {{-- <span class="fav-job"><i class="la la-heart-o"></i></span> --}}
                                                                    {{-- <i>{{ CommonHelper::time_elapsed_string($similarJob->created_at) }}</i> --}}
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                        @endif

                                        @if (!$categoriesWithCounts->isEmpty())
                                            <div class="job-overview">
                                                <h3>Job By Category</h3>
                                                <ul style="max-height: 400px; overflow: scroll;">
                                                    @foreach ($categoriesWithCounts as $category)
                                                        <li class="pl-0 m-0">
                                                            <a href="{{ route('job.index', ['category' => $category->id]) }}" style="font-size: 13px;">{{ $category->name }} <span class="text-primary" style="float: revert;">({{ $category->active_jobs_count }})</span></a>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endif

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('styles')
    <style>
        .apply-alternative a.btn-upload-cv:hover {
            background: var(--suggested_blue);
            border-color: var(--suggested_blue);
            color: var(--suggested_white);
        }

        .candidate-profile.profile-form-edit {
            min-height: 400px;
        }
        .custom-file-label::before {
            content: none;
        }
        .custom-file-label::after {
            right: 0;
            width: auto !important;
            height: auto !important;
            left: unset;
        }
        .custom-file-input {
            cursor: pointer;
        }
        .custom-margin-padding{
            margin-left: -10px;
            padding-left: 10px;
            padding-right: 10px;
        }
    </style>
@endsection
    
@section('scripts')
    <script>
        $(document).ready(function(){
            $('.apply-thisjob-now').click(function(){
                var cvUploaded = $(this).data('cvuploaded');

                if(guest == 1){
                    window.location.replace(login_url);

                    return;
                }else if(cvUploaded != 1){
                    $('.cv-required').removeClass('d-none');
                    $('.btn-upload-cv').removeClass('d-none');

                    return;
                }

                $('#job-application-div').removeClass('d-none');
                
                $('html, body').animate({
                    scrollTop: $("#scroll-here-while-applying").offset().top
                }, 1000);
            });
        });

        $(function() {
            $("input:file").change(function (){
                var fileName = $(this).val().split('\\').pop();;
                $(".custom-file-label").html(fileName);
            });
        });
    </script>
@endsection
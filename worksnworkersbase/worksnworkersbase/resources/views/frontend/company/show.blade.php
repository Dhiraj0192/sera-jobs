@extends('frontend.layouts.job-layout')
@section('title', $company->name)
@section('job_title', $company->name)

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
                                                <div class="job-thumb"> <img src="{{ $company->image_thumb_path }}" class="img-fluid" alt="" /></div>
                                                <div class="job-single-info3">
                                                    <h3>{{ $company->name }}</h3>
                                                    <span><i class="la la-map-marker"></i>{{ $company->address }}</span>
                                                    <ul class="tags-jobs">
                                                        @if (!empty($company->employerDetail->land_line_number))
                                                            <li>
                                                                <a href="tel: {{ $company->employerDetail->land_line_number }}">
                                                                    <i class="la la-phone"></i> Land Line: {{ $company->employerDetail->land_line_number }}
                                                                </a>
                                                            </li>
                                                        @endif
                                                        @if (!empty($company->phone))
                                                            <li>
                                                                <a href="tel: {{ $company->phone }}">
                                                                    <i class="la la-mobile-phone"></i> Mobile: {{ $company->phone }}
                                                                </a>
                                                            </li>
                                                        @endif
                                                        @if (!empty($company->email))
                                                            <li>
                                                                <a href="mailto:{{ $company->email }}">
                                                                    <i class="la la-envelope"></i> Email {{ $company->email }}
                                                                </a>
                                                            </li>
                                                        @endif
                                                    </ul>
                                                </div>
                                            </div><!-- Job Head -->
                                        </div>
                                        <div class="col-lg-4 text-right">
                                            @if (!empty($company->employerDetail->facebook) || !empty($company->employerDetail->twitter) || !empty($company->employerDetail->linkedin) || !empty($company->employerDetail->instagram) || !empty($company->employerDetail->website))
                                                <div class="share-bar">
                                                    {{-- <a href="#" title="" class="share-google"><i class="la la-google"></i></a> --}}
                                                    @if (!empty($company->employerDetail->facebook))
                                                        <a href="{{ $company->employerDetail->facebook }}" title="" class="share-fb" target="_blank"><i class="fa fa-facebook"></i></a>
                                                    @endif
                                                    @if (!empty($company->employerDetail->twitter))
                                                        <a href="{{ $company->employerDetail->twitter }}" title="" class="share-twitter" target="_blank"><i class="fa fa-twitter"></i></a>
                                                    @endif
                                                    @if (!empty($company->employerDetail->linkedin))
                                                        <a href="{{ $company->employerDetail->linkedin }}" title="" class="share-linkedin" target="_blank"><i class="fa fa-linkedin"></i></a>
                                                    @endif
                                                    @if (!empty($company->employerDetail->instagram))
                                                        <a href="{{ $company->employerDetail->instagram }}" title="" class="share-instagram" target="_blank"><i class="fa fa-instagram"></i></a>
                                                    @endif
                                                    @if (!empty($company->employerDetail->website))
                                                        <a href="{{ $company->employerDetail->website }}" title="" class="share-website" target="_blank"><i class="fa fa-globe"></i></a>
                                                    @endif
                                                </div>
                                            @endif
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
                            <div class="job-wide-devider">
                                <div class="row">
                                    <div class="col-lg-8 column">
                                        <div class="job-overview">
                                            <h3>Company Information</h3>
                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <ul class="border-0">
                                                        @if (!empty($company->employerDetail->established_date))
                                                            <li><i class="la la-calendar"></i><h3>Established on</h3><span>{{ $company->employerDetail->established_date }}</span></li>
                                                        @endif

                                                        @if (!empty($company->employerDetail->team_size))
                                                            <li><i class="la la-users"></i><h3>Team Size</h3><span>{{ $company->employerDetail->team_size }}</span></li>
                                                        @endif
                                                        
                                                        @if (!empty($company->address))
                                                            <li><i class="la la-map-marker"></i><h3>address</h3><span>{{ $company->address }}</span></li>
                                                        @endif

                                                        @if (!empty($company->employerDetail->website))
                                                            <li><i class="la la-calendar"></i><h3>website</h3><span>{{ $company->employerDetail->website }}</span></li>
                                                        @endif

                                                        @if (!empty($company->employerDetail->land_line_number))
                                                            <li><i class="la la-phone"></i><h3>Land Line Number</h3><span>{{ $company->employerDetail->land_line_number }}</span></li>
                                                        @endif

                                                        @if (!empty($company->mobile))
                                                            <li><i class="la la-mobile-phone"></i><h3>mobile</h3><span>{{ $company->mobile }}</span></li>
                                                        @endif
                                                        
                                                        <li><i class="la la-briefcase"></i><h3>Posted Jobs</h3><span>{{ $company->jobs->count() }}</span></li>
                                                        <li><i class="la la-briefcase"></i><h3>Active Jobs</h3><span>{{ $company->active_jobs->count() }}</span></li>
                                                        
                                                        {{-- <li><i class="la la-envelope"></i><h3>email</h3><span>{{ $company->email }}</span></li>
                                                        <li><i class="la la-facebook-f"></i><h3>facebook</h3><span>{{ $company->employerDetail->facebook }}</span></li>
                                                        <li><i class="la la-twitter"></i><h3>twitter</h3><span>{{ $company->employerDetail->twitter }}</span></li>
                                                        <li><i class="la la-linkedin"></i><h3>linkedin</h3><span>{{ $company->employerDetail->linkedin }}</span></li>
                                                        <li><i class="la la-instagram"></i><h3>instagram</h3><span>{{ $company->employerDetail->instagram }}</span></li> --}}
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="job-details bg-light custom-margin-padding custom-job-details">
                                            <h3>About {{ $company->name }}</h3>
                                            <div class="my-1 p-0">
                                                {!! $company->employerDetail->description !!}
                                            </div>
                                        </div>

                                        @if (!$companyJobs->isEmpty())
                                            <div class="recent-jobs">
                                                <h3>Jobs from {{ $company->name }}</h3>
                                                <div class="job-list-modern">
                                                    {{-- Grid View Customized Start --}}
                                                    <div class="job-grid-sec">
                                                        <div class="row">
                                                            @foreach ($companyJobs as $companyJob)
                                                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                                    <div class="job-grid border slide-up-effect">
                                                                        <div class="row">
                                                                            {{-- <div class="col-4">
                                                                                <div class="c-logo mt-2 border-dotted" style="width: auto;">
                                                                                    <img src="{{ $companyJob->employer->image_thumb_path }}" alt="" style="max-height: 115px;">
                                                                                </div>
                                                                            </div> --}}
                                                                            <div class="col-12">
                                                                                <div class="job-title-sec">
                                                                                    <h3 class="mt-3"><a href="{{ route('job.show', $companyJob->slug) }}" title="">{{ $companyJob->title }}</a></h3>
                                                                                    {{-- <span>{{ $companyJob->employer->name }}</span> --}}
                                                                                </div>
                                                                                <span class="job-lctn"><i class="la la-map-marker"></i> {{ $companyJob->location }}</span>
                                                                                <a class="btn-view-job" href="{{ route('job.show', $companyJob->slug) }}" title="">View Job</a>
                                                                            </div>
                                                                        </div>
                                                                    </div><!-- JOB Grid -->
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                    {{-- Grid View Customized End --}}
                                                </div>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="col-lg-4 column">
                                        @if (!$otherCompanies->isEmpty())
                                            <div class="job-overview">
                                                <h3>Other Companies</h3>
                                                <div class="job-list-modern">
                                                    <div class="job-listings-sec">
                                                        @foreach ($otherCompanies as $otherCompany)
                                                            <div class="job-listing wtabs slide-up-effect">
                                                                <div class="job-title-sec">
                                                                    <div class="c-logo px-4"> <img src="{{ $otherCompany->image_thumb_path }}" alt="" /> </div>
                                                                    <h3><a href="{{ route('company.show', $otherCompany->id) }}" title="">{{ $otherCompany->name }}</a></h3>
                                                                    <div class="job-lctn"><i class="la la-map-marker"></i>{{ $otherCompany->address }}</div>
                                                                </div>
                                                                <div class="job-style-bx pt-0">
                                                                    <a class="btn-view-job import-job-grid-btn-style mt-0" href="{{ route('company.show', $otherCompany->id) }}" title="">View</a>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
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
        .custom-margin-padding{
            margin-left: -10px;
            padding-left: 10px;
            padding-right: 10px;
        }
    </style>
@endsection
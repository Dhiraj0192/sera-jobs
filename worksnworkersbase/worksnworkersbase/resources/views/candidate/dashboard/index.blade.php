@extends('candidate.layouts.main')
@section('title', 'Dashboard')

@section('content')
    <section>
        <div class="block remove-top">
            <div class="container">
                <div class="row no-gape">
                    
                    @include('candidate.layouts.templates.sidebar')

                    <div class="col-lg-9 column">
                        <div class="padding-left">
                            {{-- <div class="manage-jobs-sec">
                                <div class="border-title"><h3>Dashboard</h3></div>
                            </div> --}}

                            <div class="manage-jobs-sec">
                                <h3>Dashboard</h3>
                                <div class="cat-sec">
                                    <div class="row no-gape">
                                        <div class="col-lg-4 col-md-4 col-sm-12">
                                            <div class="p-category">
                                                <a href="{{ route('candidate.profile.index') }}" title="">
                                                    <i class="la la-file-text"></i>
                                                    <span>My Profile</span>
                                                    <p>View Profile</p>
                                                </a>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-4 col-sm-12">
                                            <div class="p-category">
                                                <a href="{{ route('candidate.job.applied-jobs') }}" title="">
                                                    <i class="la la-paper-plane"></i>
                                                    <span>Applied Jobs</span>
                                                    <p>{{ $appliedJobsCount }}</p>
                                                </a>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-4 col-sm-12">
                                            <div class="p-category">
                                                <a href="{{ route('candidate.shortlist.index') }}" title="">
                                                    <i class="la la-heart-o"></i>
                                                    <span>Wishlists </span>
                                                    <p>{{ $shortListedJobsCount }}</p>
                                                </a>
                                            </div>
                                        </div>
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

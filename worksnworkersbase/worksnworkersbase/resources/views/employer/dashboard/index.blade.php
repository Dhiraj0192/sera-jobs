@extends('employer.layouts.main')
@section('title', 'Dashboard')

@section('content')
    <section>
        <div class="block remove-top">
            <div class="container">
                <div class="row no-gape">
                    
                    @include('employer.layouts.templates.sidebar')

                    <div class="col-lg-9 column">
                        <div class="padding-left">
                            <div class="manage-jobs-sec">
                                <h3>Dashboard</h3>
                                <div class="cat-sec">
                                    <div class="row no-gape">
                                        <div class="col-lg-4 col-md-4 col-sm-12">
                                            <div class="p-category">
                                                <a href="{{ route('employer.profile.index') }}" title="">
                                                    <i class="la la-file-text"></i>
                                                    <span>Company Profile</span>
                                                    <p>View Profile</p>
                                                </a>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-4 col-sm-12">
                                            <div class="p-category">
                                                <a href="{{ route('employer.jobs.index') }}" title="">
                                                    <i class="la la-briefcase"></i>
                                                    <span>Jobs Posted</span>
                                                    <p>{{ $postedJobCount }}</p>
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

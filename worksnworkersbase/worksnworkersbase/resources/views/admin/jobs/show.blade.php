@extends('admin.layouts.app')

@section('page_title', 'View Job #' . $job->id)

@php
    $breadcrumbs = [
        [
            'title' => 'Dashboard',
            'link' => route('admin.dashboard')
        ],
        [
            'title' => 'Jobs',
            'link' => route('admin.jobs.index')
        ],
        [
            'title' => 'View Job #' . $job->id,
            'active' => true
        ]
    ];
@endphp

@section('content')
    <div class="pd-x-20 pd-sm-x-30 pd-t-20 pd-sm-t-30">
        <div class="row">
            <div class="col-lg-6">
                <h4 class="tx-gray-800 mg-b-5">View Job #{{ $job->id }}</h4>
            </div>
            <div class="col-lg-6 text-right">
                <a href="javascript:void(0)" class="btn btn-light" onclick="goBack()"><i class="ion-android-arrow-back"></i> Back</a>
            </div>
        </div>
    </div>

    <div class="br-pagebody">
        <div class="br-section-wrapper">
            
            <h6 class="tx-gray-800 tx-uppercase tx-bold tx-14 mg-b-10">Details</h6>

            <div class="bd bd-gray-300 rounded table-responsive">
                <table class="table mg-b-0">
                    <tbody>
                        <tr>
                            <th scope="row" class="col-2">Id</th>
                            <td>{{ $job->id }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Title</th>
                            <td>{{ $job->title }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Slug</th>
                            <td>{{ $job->slug }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Url</th>
                            <td><a href="{{ route('job.show', $job->slug) }}" target="_blank">{{ route('job.show', $job->slug) }}</a></td>
                        </tr>
                        <tr>
                            <th scope="row">Organization</th>
                            <td>{{ $job->employer->name }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Category</th>
                            <td>{{ $job->category->name }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Salary (NPR.)</th>
                            <td>
                                @if ($job->salary_negotiable == 1)
                                    Negotiable
                                @else
                                    {{ $job->min_salary . '-' . $job->max_salary }}
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">Experience</th>
                            <td>{{ $job->experience }} Months</td>
                        </tr>
                        <tr>
                            <th scope="row">Location</th>
                            <td>{{ $job->location }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Job Description</th>
                            <td>{!! $job->description !!}</td>
                        </tr>
                        <tr>
                            <th scope="row">Job Specification</th>
                            <td>{!! $job->job_specification !!}</td>
                        </tr>
                        <tr>
                            <th scope="row">Job Type</th>
                            <td>{{ $job->job_type }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Job Level</th>
                            <td>{{ $job->job_level }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Qualification</th>
                            <td>{{ $job->qualification }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Gender</th>
                            <td>{{ $job->gender }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Deadline</th>
                            <td>{{ $job->deadline }}</td>
                        </tr>
                        <tr>
                            <th scope="row"># of Openings</th>
                            <td>{{ $job->vacant_post }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Views</th>
                            <td>{{ $job->views }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Applications</th>
                            <td>{{ $job->applications->count() }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Featured</th>
                            <td>{{ $job->featured == 1 ? 'Yes' : 'No' }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Status</th>
                            <td>{{ $job->status == 1 ? 'Active' : 'Inactive' }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Posted On</th>
                            <td>{{ date('Y-m-d', strtotime($job->created_at)) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            @if ($job->applications->count() > 0)
                <a href="{{ route('admin.job-application.index', $job->id) }}" class="btn btn-primary mg-t-10" title=""><i class="fa fa-list"></i> View Job Applications</a>
            @endif
        </div><!-- br-section-wrapper -->
    </div><!-- br-pagebody -->
@endsection
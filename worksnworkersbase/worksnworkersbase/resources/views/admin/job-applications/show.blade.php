@extends('admin.layouts.app')

@section('page_title', 'View Job Application #' . $job_application->id)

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
            'title' => 'Applications',
            'link' => route('admin.job-application.index', $job->id)
        ],
        [
            'title' => 'View Application #' . $job_application->id,
            'active' => true
        ]
    ];
@endphp

@section('content')
    <div class="pd-x-20 pd-sm-x-30 pd-t-20 pd-sm-t-30">
        <div class="row">
            <div class="col-lg-6">
                <h4 class="tx-gray-800 mg-b-5">View Job Application #{{ $job_application->id }}</h4>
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
                            <th scope="row" class="col-2">Job Application Id</th>
                            <td>{{ $job_application->id }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Job Title</th>
                            <td>{{ $job_application->job->title }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Organization Name</th>
                            <td>{{ $job_application->job->employer->name }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Cover Letter</th>
                            <td>{!! $job_application->cover_letter !!}</td>
                        </tr>
                        @if (!empty($job_application->cover_letter_file) && Storage::disk('uploads')->exists($job_application->cover_letter_file))
                            <tr>
                                <th scope="row">Cover Letter File</th>
                                <td>
                                    <a href="{{ $job_application->cover_letter_path }}" target="_blank">
                                        <i class="fa fa-file-word-o" aria-hidden="true" style="font-size: 28px;"></i>
                                    </a>
                                </td>
                            </tr>
                        @endif
                        <tr>
                            @php
                                $statusArray = CommonHelper::jobApplicationStatusArray($job_application->status);
                            @endphp
                            
                            <th scope="row">Status</th>
                            <td>
                                <p class="{{ $statusArray['class'] }}">{{ $statusArray['text'] }}</p>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">Applied On</th>
                            <td>{!! $job_application->created_at !!}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <h6 class="tx-gray-800 tx-uppercase tx-bold tx-14 mg-b-10 mg-t-20">Candidate Details</h6>

            <div class="bd bd-gray-300 rounded table-responsive">
                <table class="table mg-b-10">
                    <tbody>
                        <tr>
                            <th scope="row" class="col-2">Full Name</th>
                            <td>{{ $candidate->name }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Email</th>
                            <td>{{ $candidate->email }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Mobile Number</th>
                            <td>{{ $candidate->phone }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Address</th>
                            <td>{{ $candidate->address }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Image</th>
                            <td><span class="round"><img src="{{ $candidate->image_thumb_path }}" alt="" class="img-50x50 rounded" /></span></td>
                        </tr>
                        <tr>
                            <th scope="row">Created At</th>
                            <td>{{ $candidate->created_at }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            @if ($candidate->cv_path)
                <h6 class="tx-gray-800 tx-uppercase tx-bold tx-14 mg-t-10 mg-b-10 mg-t-20">CV</h6>

                <div class="row">
                    <div class="col-md-12">
                        <p>
                            <a href="{{ $candidate->cv_path }}" target="_blank">
                                <i class="fa fa-file-pdf-o" aria-hidden="true" style="font-size: 28px;"></i>
                            </a>
                        </p>
                    </div>
                </div>
            @endif

            @if (!$candidate->preferedJobCategories->isEmpty())
                <h6 class="tx-gray-800 tx-uppercase tx-bold tx-14 mg-t-10 mg-b-10 mg-t-20">Prefered Job Categories</h6>

                <div class="row">
                    <div class="col-md-10">
                        <p>
                            {{ implode(', ', $candidate->preferedJobCategories->pluck('name')->toArray()) }}
                        </p>
                    </div>
                </div>
            @endif

            @if (!$candidate->educations->isEmpty())
                <h6 class="tx-gray-800 tx-uppercase tx-bold tx-14 mg-t-10 mg-b-10 mg-t-20">Education</h6>

                <div class="bd bd-gray-300 rounded table-responsive">
                    <table class="table mg-b-0">
                        <thead>
                            <tr>
                                <th scope="col">Duration</th>
                                <th scope="col">Institution</th>
                                <th scope="col">Degree</th>
                                <th scope="col">Subject</th>
                                <th scope="col">Description</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($candidate->educations as $education)
                                <tr>
                                    <th scope="row">
                                        @php
                                            $education_duration = date('Y', strtotime($education->from)) . ' - ';
                                            $education_duration .= $education->currently_studying == 1 ? 'Present' : date('Y', strtotime($education->to));
                                        @endphp
                                        {{ $education_duration }}
                                    </th>
                                    <td>{{ $education->institution }}</td>
                                    <td>{{ $education->degree }}</td>
                                    <td>{{ $education->subject }}</td>
                                    <td>{{ $education->description }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            @if (!$candidate->workExperiences->isEmpty())
                <h6 class="tx-gray-800 tx-uppercase tx-bold tx-14 mg-t-10 mg-b-10 mg-t-20">Experience</h6>

                <div class="bd bd-gray-300 rounded table-responsive">
                    <table class="table mg-b-0">
                        <thead>
                            <tr>
                                <th scope="col">Duration</th>
                                <th scope="col">Organization</th>
                                <th scope="col">Location</th>
                                <th scope="col">Designation</th>
                                <th scope="col">Description</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($candidate->workExperiences as $experience)
                                <tr>
                                    <th scope="row">
                                        @php
                                        $experience_duration = date('Y', strtotime($experience->from)) . ' - ';
                                        $experience_duration .= ( $experience->currently_working == 1 ? 'Present' : date('Y', strtotime($experience->to)) );
                                    @endphp
                                    {{ $experience_duration }}
                                    </th>
                                    <td>{{ $experience->organization }}</td>
                                    <td>{{ $experience->location }}</td>
                                    <td>{{ $experience->designation }}</td>
                                    <td>{{ $experience->description }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            @if (!$candidate->skills->isEmpty())
                <h6 class="tx-gray-800 tx-uppercase tx-bold tx-14 mg-t-10 mg-b-10 mg-t-20">Skills</h6>

                @foreach ($candidate->skills as $skill)
                    <span>{{ $skill->skill }}</span>
                    <div class="progress">
                        <div class="progress-bar" role="progressbar" style="width: {{ $skill->level }}%;" aria-valuenow="{{ $skill->level }}" aria-valuemin="0" aria-valuemax="100">{{ $skill->level }}%</div>
                    </div>
                @endforeach
            @endif

            @if (!$candidate->trainings->isEmpty())
                <h6 class="tx-gray-800 tx-uppercase tx-bold tx-14 mg-t-10 mg-b-10 mg-t-20">Training</h6>

                <div class="bd bd-gray-300 rounded table-responsive">
                    <table class="table mg-b-0">
                        <thead>
                            <tr>
                                <th scope="col">Duration</th>
                                <th scope="col">Institution</th>
                                <th scope="col">Subject</th>
                                <th scope="col">Description</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($candidate->trainings as $training)
                                <tr>
                                    <th scope="row">
                                        @php
                                            $training_duration = date('Y', strtotime($training->from)) . ' - ';
                                            $training_duration .= $training->currently_studying == 1 ? 'Present' : date('Y', strtotime($training->to));
                                        @endphp
                                        {{ $training_duration }}
                                    </th>
                                    <td>{{ $training->institution }}</td>
                                    <td>{{ $training->subject }}</td>
                                    <td>{{ $training->description }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

        </div><!-- br-section-wrapper -->
    </div><!-- br-pagebody -->
@endsection

@section('styles')
    <style>
        img.img-50x50 {
            max-width: 50px;
            max-height: 50px;
        }
    </style>
@endsection
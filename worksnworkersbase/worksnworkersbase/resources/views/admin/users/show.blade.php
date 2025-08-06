@extends('admin.layouts.app')

@section('page_title', 'View User #' . $user->id)

@php
    $breadcrumbs = [
        [
        'title' => 'Dashboard',
        'link' => route('admin.dashboard')
        ],
        [
        'title' => 'Users',
        // 'link' => route('admin.users.index')
        ],
        [
        'title' => 'Employers',
        'link' => route('admin.users.type', 'employers')
        ],
        [
        'title' => 'View',
        'active' => true
        ]
    ];
@endphp

@section('content')
    <div class="pd-x-20 pd-sm-x-30 pd-t-20 pd-sm-t-30">
        <div class="row">
            <div class="col-lg-6">
                <h4 class="tx-gray-800 mg-b-5">View User #{{ $user->id }}</h4>
            </div>
            <div class="col-lg-6 text-right">
                @if ($user->isEmployer())
                    @if(Auth::user()->isImpersonating())
                        <a href="{{ action('UserController@stopImpersonate') }}" class="btn btn-info"><i class="ion-stop"></i> Stop Access</a>
                    @else
                        <a href="{{ route('admin.impersonate', $user->id) }}" class="btn btn-info"><i class="ion-ios-play"></i> Start Access</a>
                    @endif

                    @if (!$user->hasVerifiedEmail())
                        <a href="{{ route('admin.users.verify-email', $user->id) }}" class="btn btn-info"><i class="ion-checkmark"></i> Verify Email</a>
                    @endif
                @endif

                <a href="javascript:void(0)" class="btn btn-light" onclick="goBack()"><i class="ion-android-arrow-back"></i> Back</a>
            </div>
        </div>
    </div>

    <div class="br-pagebody">
        <div class="br-section-wrapper">
            @if ($user->isCandidate())
                <h6 class="tx-gray-800 tx-uppercase tx-bold tx-14 mg-b-10">Details</h6>

                <div class="bd bd-gray-300 rounded table-responsive">
                    <table class="table mg-b-10">
                        <tbody>
                            <tr>
                                <th scope="row" class="col-2">Full Name</th>
                                <td>{{ $user->name }}</td>
                            </tr>
                            <tr>
                                <th scope="row">Email</th>
                                <td>{{ $user->email }}</td>
                            </tr>
                            <tr>
                                <th scope="row">Mobile Number</th>
                                <td>{{ $user->phone }}</td>
                            </tr>
                            <tr>
                                <th scope="row">Address</th>
                                <td>{{ $user->address }}</td>
                            </tr>
                            <tr>
                                <th scope="row">Image</th>
                                <td><span class="round"><img src="{{ $user->image_thumb_path }}" alt="" class="img-50x50 rounded" /></span></td>
                            </tr>
                            <tr>
                                <th scope="row">Created At</th>
                                <td>{{ $user->created_at }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                @if ($user->cv_path)
                    <h6 class="tx-gray-800 tx-uppercase tx-bold tx-14 mg-t-10 mg-b-10 mg-t-20">CV</h6>

                    <div class="row">
                        <div class="col-md-12">
                            <p>
                                <a href="{{ $user->cv_path }}" target="_blank">
                                    <i class="fa fa-file-pdf-o" aria-hidden="true" style="font-size: 28px;"></i>

                                </a>
                            </p>
                        </div>
                    </div>
                @endif

                @if (!$user->preferedJobCategories->isEmpty())
                    <h6 class="tx-gray-800 tx-uppercase tx-bold tx-14 mg-t-10 mg-b-10 mg-t-20">Prefered Job Categories</h6>

                    <div class="row">
                        <div class="col-md-10">
                            <p>
                                {{ implode(', ', $user->preferedJobCategories->pluck('name')->toArray()) }}
                            </p>
                        </div>
                    </div>
                @endif

                @if (!$user->educations->isEmpty())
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
                                @foreach ($user->educations as $education)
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

                @if (!$user->workExperiences->isEmpty())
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
                                @foreach ($user->workExperiences as $experience)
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

                @if (!$user->skills->isEmpty())
                    <h6 class="tx-gray-800 tx-uppercase tx-bold tx-14 mg-t-10 mg-b-10 mg-t-20">Skills</h6>

                    @foreach ($user->skills as $skill)
                        <span>{{ $skill->skill }}</span>
                        <div class="progress">
                            <div class="progress-bar" role="progressbar" style="width: {{ $skill->level }}%;" aria-valuenow="{{ $skill->level }}" aria-valuemin="0" aria-valuemax="100">{{ $skill->level }}%</div>
                        </div>
                    @endforeach
                @endif

                @if (!$user->trainings->isEmpty())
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
                                @foreach ($user->trainings as $training)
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
            @else
                <h6 class="tx-gray-800 tx-uppercase tx-bold tx-14 mg-b-10">Details</h6>

                <div class="bd bd-gray-300 rounded table-responsive">
                    <table class="table mg-b-0">
                        <tbody>
                            <tr>
                                <th scope="row" class="col-2">Full Name</th>
                                <td>{{ $user->name }}</td>
                            </tr>
                            @if (!empty($user->employerDetail))
                                <tr>
                                    <th scope="row">Established Date</th>
                                    <td>{{ $user->employerDetail->established_date }}</td>
                                </tr>
                                <tr>
                                    <th scope="row">Team Size</th>
                                    <td>{{ $user->employerDetail->team_size }}</td>
                                </tr>
                                <tr>
                                    <th scope="row">Description</th>
                                    <td>{!! $user->employerDetail->description !!}</td>
                                </tr>
                            @endif
                            <tr>
                                <th scope="row">Email</th>
                                <td>{{ $user->email }}</td>
                            </tr>
                            <tr>
                                <th scope="row">Mobile Number</th>
                                <td>{{ $user->phone }}</td>
                            </tr>
                            <tr>
                                <th scope="row">Land Line Number</th>
                                <td>{{ $user->employerDetail->land_line_number }}</td>
                            </tr>
                            <tr>
                                <th scope="row">Address</th>
                                <td>{{ $user->address }}</td>
                            </tr>
                            <tr>
                                <th scope="row">Image</th>
                                <td><span class="round"><img src="{{ $user->image_thumb_path }}" alt="" class="img-50x50 rounded" /></span></td>
                            </tr>
                            @if (!empty($user->employerDetail))
                                <tr>
                                    <th scope="row">Website</th>
                                    <td>{{ $user->employerDetail->website }}</td>
                                </tr>
                                <tr>
                                    <th scope="row">Facebook</th>
                                    <td>{{ $user->employerDetail->facebook }}</td>
                                </tr>
                                <tr>
                                    <th scope="row">Twitter</th>
                                    <td>{{ $user->employerDetail->twitter }}</td>
                                </tr>
                                <tr>
                                    <th scope="row">Linkedin</th>
                                    <td>{{ $user->employerDetail->linkedin }}</td>
                                </tr>
                                <tr>
                                    <th scope="row">Instagram</th>
                                    <td>{{ $user->employerDetail->instagram }}</td>
                                </tr>
                            @endif
                            <tr>
                                <th scope="row">Created At</th>
                                <td>{{ $user->created_at }}</td>
                            </tr>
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
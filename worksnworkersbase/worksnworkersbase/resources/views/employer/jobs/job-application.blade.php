@extends('employer.layouts.main')
@section('title', 'Job Application - ' . $job->title)

@section('content')
    <section>
        <div class="block remove-top">
            <div class="container">
                <div class="row no-gape">
                    
                    @include('employer.layouts.templates.sidebar')

                    <div class="col-lg-9 column">
                        <div class="padding-left">
                            <div class="manage-jobs-sec">
                                <div class="border-title"><h3>Personal Information</h3></div>
                                <div class="personal-info-sec">
                                    <div class="row">
                                        <div class="col-md-10">
                                            <p><strong>Full Name:</strong> {{ $candidate->name }}</p>
                                            <p><strong>Email:</strong> {{ $candidate->email }}</p>
                                            <p><strong>Phone:</strong> {{ $candidate->phone }}</p>
                                            <p><strong>Address:</strong> {{ $candidate->address }}</p>
                                        </div>
                                        <div class="col-md-2">
                                            <span class="round"><img src="{{ $candidate->image_thumb_path }}" alt="" class="img-fluid rounded float-right" /></span>
                                        </div>
                                    </div>
                                </div>

                                @if ($candidate->cv_path)
                                    <div class="border-title"><h3>CV</h3></div>

                                    <div class="personal-info-sec">
                                        <div class="row">
                                            <div class="col-md-10">
                                                <p>
                                                    <a href="{{ $candidate->cv_path }}" target="_blank">
                                                        <i class="la la-file-pdf-o" style="font-size: 28px;"></i>
                                                    </a>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                @if (!$candidate->educations->isEmpty())
                                    <div class="border-title"><h3>Education</h3></div>

                                    <div class="edu-history-sec">
                                        @foreach ($candidate->educations as $education)
                                            <div class="edu-history">
                                                <i class="la la-graduation-cap"></i>
                                                <div class="edu-hisinfo">
                                                    <h3>{{ $education->degree }}</h3>
                                                    @php
                                                        $education_duration = date('Y', strtotime($education->from)) . ' - ';
                                                        $education_duration .= $education->currently_studying == 1 ? 'Present' : date('Y', strtotime($education->to));
                                                    @endphp
                                                    <i>{{ $education_duration }}</i>
                                                    <span>{{ $education->institution }} <i>{{ $education->subject }}</i></span>
                                                    @if (!empty($education->description))
                                                        <p>{{ $education->description }}</p>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                                
                                @if (!$candidate->workExperiences->isEmpty())
                                    <div class="border-title"><h3>Work Experience</h3></div>
                                    <div class="edu-history-sec">
                                        @foreach ($candidate->workExperiences as $experience)
                                            <div class="edu-history style2">
                                                <i></i>
                                                <div class="edu-hisinfo">
                                                    <h3>{{ $experience->designation }} <span>{{ $experience->organization }}</span></h3>
                                                    <i class="la la-map-marker"> {{ $experience->location }}</i>
                                                    @php
                                                        $experience_duration = date('Y', strtotime($experience->from)) . ' - ';
                                                        $experience_duration .= ( $experience->currently_working == 1 ? 'Present' : date('Y', strtotime($experience->to)) );
                                                    @endphp
                                                    <i>{{ $experience_duration }}</i>
                                                    @if (!empty($experience->description))
                                                        <p>{{ $experience->description }}</p>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif

                                @if (!$candidate->skills->isEmpty())
                                    <div class="border-title"><h3>Professional Skills</h3></div>
                                    <div class="progress-sec">
                                        @foreach ($candidate->skills as $skill)
                                            <div class="progress-sec with-edit">
                                                <span>{{ $skill->skill }}</span>
                                                <div class="progressbar"> <div class="progress" style="width: {{ $skill->level }}%;"><span>{{ $skill->level }}%</span></div> </div>
                                            </div>
                                        @endforeach
                                        
                                    </div>
                                @endif

                                @if (!$candidate->trainings->isEmpty())
                                    <div class="border-title"><h3>Training</h3></div>

                                    <div class="edu-history-sec">
                                        @foreach ($candidate->trainings as $training)
                                            <div class="edu-history">
                                                <i class="la la-certificate"></i>
                                                <div class="edu-hisinfo">
                                                    <h3>{{ $training->subject }}</h3>
                                                    @php
                                                        $training_duration = date('Y', strtotime($training->from)) . ' - ';
                                                        $training_duration .= $training->currently_studying == 1 ? 'Present' : date('Y', strtotime($training->to));
                                                    @endphp
                                                    <i>{{ $training_duration }}</i>
                                                    <span>
                                                        {{ $training->institution }}
                                                    </span>
                                                    @if (!empty($training->description))
                                                        <p>{{ $training->description }}</p>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif

                                <div class="border-title"><h3>Cover Letter</h3></div>
                                <p style="margin-left: 30px;">{{ $jobApplication->cover_letter }}</p>

                                @if (!empty($jobApplication->cover_letter_file) && Storage::disk('uploads')->exists($jobApplication->cover_letter_file))
                                    <div class="border-title"><h3>Cover Letter File</h3></div>

                                    <div class="personal-info-sec">
                                        <div class="row">
                                            <div class="col-md-10">
                                                <p>
                                                    <a href="{{ $jobApplication->cover_letter_path }}" target="_blank">
                                                        <i class="la la-file-word-o" style="font-size: 28px;"></i>
                                                    </a>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <div class="border-title"><h3>Actions</h3></div>

                                <div class="personal-info-sec">
                                    <div class="row">
                                        <div class="col-md-10 candidate-profile profile-form-edit">
                                            <form method="POST" action="{{ route('employer.jobs.job-application.update', $jobApplication->id) }}" id="job-application-status-form" class="px-0">
                                                @csrf
                                                @method('PATCH')

                                                <div class="row">
                                                    <div class="col-lg-6">
                                                        @php
                                                            $options = CommonHelper::getJobApplicationStatusOptions();
                                                        @endphp
                                                        <span class="pf-title mt-0">Status</span>
                                                        <div class="pf-field">
                                                            <select name="status" class="chosen @error('status') is-invalid @enderror">
                                                                <option value="">--Select--</option>
                                                                @foreach ($options as $option)
                                                                    <option value="{{ $option['value'] }}" {{ old('status', $jobApplication->status) == $option['value'] ? 'selected' : '' }}>{{ $option['text'] }}</option>
                                                                @endforeach
                                                            </select>
                                                            @error('status')
                                                                <div class="invalid-feedback font-weight-bold">
                                                                    {{ $message }}
                                                                </div>
                                                            @enderror
                                                        </div>
                                                    </div>

                                                    <div class="w-100"></div>

                                                    <div class="col-lg-12">
                                                        <button type="submit" class="float-left btn-job-application-status" data-form_id="job-application-status-form">Update</button>
                                                    </div>
                                                </div>
                                            </form>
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

@section('scripts')
    <script>
        $('.btn-job-application-status').click(function(e){
            e.preventDefault();

            var confirmation = confirm('Are you sure?');

            console.log(confirmation);
            if(confirmation == true){
                var formId = $(this).data('form_id');

                $('#' + formId).submit();
            }
        });
    </script>
@endsection
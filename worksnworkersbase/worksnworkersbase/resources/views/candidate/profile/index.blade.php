@extends('candidate.layouts.main')
@section('title', 'Profile')

@section('content')
    <section>
        <div class="block remove-top">
            <div class="container">
                <div class="row no-gape">
                    
                    @include('candidate.layouts.templates.sidebar')

                    <div class="col-lg-9 column">
                        <div class="padding-left">
                            <div class="manage-jobs-sec">
                                <div class="border-title"><h3>Personal Information</h3><a href="{{ route('candidate.profile.edit') }}" title=""><i class="la la-pencil"></i> Edit</a></div>
                                <div class="personal-info-sec">
                                    <div class="row">
                                        <div class="col-md-10">
                                            <p><strong>Full Name:</strong> {{ $user->name }}</p>
                                            <p><strong>Email:</strong> {{ $user->email }}</p>
                                            <p><strong>Phone:</strong> {{ $user->phone }}</p>
                                            <p><strong>Address:</strong> {{ $user->address }}</p>
                                        </div>
                                        <div class="col-md-2">
                                            <span class="round"><img src="{{ $user->image_thumb_path }}" alt="" class="img-fluid rounded float-right" /></span>
                                        </div>
                                    </div>
                                </div>

                                <div class="border-title"><h3>CV</h3><a href="{{ route('candidate.cv.index') }}" title=""><i class="la la-upload"></i> Upload CV</a></div>

                                @if ($user->cv_path)
                                    <div class="personal-info-sec">
                                        <div class="row">
                                            <div class="col-md-10">
                                                <p>
                                                    <a href="{{ $user->cv_path }}" target="_blank">
                                                        <i class="la la-file-pdf-o" style="font-size: 28px;"></i>
                                                    </a>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <div class="border-title"><h3>Prefered Job Categories</h3><a href="{{ route('candidate.prefered-job-categories.index') }}" title=""><i class="la la-pencil"></i> Edit Preference</a></div>

                                @if (!$user->preferedJobCategories->isEmpty())
                                    <div class="personal-info-sec">
                                        <div class="row">
                                            <div class="col-md-10">
                                                <p>
                                                    {{ implode(', ', $user->preferedJobCategories->pluck('name')->toArray()) }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <div class="border-title"><h3>Education</h3><a href="{{ route('candidate.education.create') }}" title=""><i class="la la-plus"></i> Add Education</a></div>

                                @if (!$user->educations->isEmpty())
                                    <div class="edu-history-sec">
                                        @foreach ($user->educations as $education)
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
                                                <ul class="action_job">
                                                    <li><span>Edit</span><a href="{{ route('candidate.education.edit', $education->id) }}" title=""><i class="la la-pencil"></i></a></li>
                                                    <li><span>Delete</span><a href="javascript:void(0)" class="btn-delete" data-form_id="education-{{ $education->id }}" title=""><i class="la la-trash-o"></i></a></li>
                                                </ul>
                                                <form id="education-{{ $education->id }}" action="{{ route('candidate.education.destroy', $education->id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                </form>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                                
                                <div class="border-title"><h3>Work Experience</h3><a href="{{ route('candidate.work-experience.create') }}" title=""><i class="la la-plus"></i> Add Experience</a></div>
                                @if (!$user->workExperiences->isEmpty())
                                    <div class="edu-history-sec">
                                        @foreach ($user->workExperiences as $experience)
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
                                                <ul class="action_job">
                                                    <li><span>Edit</span><a href="{{ route('candidate.work-experience.edit', $experience->id) }}" title=""><i class="la la-pencil"></i></a></li>
                                                    <li><span>Delete</span><a href="javascript:void(0);" class="btn-delete" data-form_id="experience-{{ $experience->id }}" title=""><i class="la la-trash-o"></i></a></li>
                                                </ul>
                                                <form id="experience-{{ $experience->id }}" action="{{ route('candidate.work-experience.destroy', $experience->id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                </form>
                                            </div>
                                        @endforeach
                                        {{-- <div class="edu-history style2">
                                            <i></i>
                                            <div class="edu-hisinfo">
                                                <h3>Web Designer <span>Inwave Studio</span></h3>
                                                <i>2008 - 2012</i>
                                                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Proin a ipsum tellus. Interdum et malesuada fames ac ante ipsum primis in faucibus.</p>
                                            </div>
                                            <ul class="action_job">
                                                <li><span>Edit</span><a href="#" title=""><i class="la la-pencil"></i></a></li>
                                                <li><span>Delete</span><a href="#" title=""><i class="la la-trash-o"></i></a></li>
                                            </ul>
                                        </div>
                                        <div class="edu-history style2">
                                            <i></i>
                                            <div class="edu-hisinfo">
                                                <h3>CEO Founder <span>Inwave Studio</span></h3>
                                                <i>2008 - 2012</i>
                                                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Proin a ipsum tellus. Interdum et malesuada fames ac ante ipsum primis in faucibus.</p>
                                            </div>
                                            <ul class="action_job">
                                                <li><span>Edit</span><a href="#" title=""><i class="la la-pencil"></i></a></li>
                                                <li><span>Delete</span><a href="#" title=""><i class="la la-trash-o"></i></a></li>
                                            </ul>
                                        </div> --}}
                                    </div>
                                @endif
                                
                                {{-- <div class="border-title"><h3>Portfolio</h3><a href="#" title=""><i class="la la-plus"></i> Add Portfolio</a></div>
                                <div class="mini-portfolio">
                                    <div class="mp-row">
                                        <div class="mp-col">
                                            <div class="mportolio"><img src="images/resource/p1.jpg" alt="" /><a href="#" title=""><i class="la la-search"></i></a></div>
                                            <ul class="action_job">
                                            <li><span>Edit</span><a href="#" title=""><i class="la la-pencil"></i></a></li>
                                            <li><span>Delete</span><a href="#" title=""><i class="la la-trash-o"></i></a></li>
                                        </ul>
                                        </div>
                                        <div class="mp-col">
                                            <div class="mportolio"><img src="images/resource/p2.jpg" alt="" /><a href="#" title=""><i class="la la-search"></i></a></div>
                                            <ul class="action_job">
                                            <li><span>Edit</span><a href="#" title=""><i class="la la-pencil"></i></a></li>
                                            <li><span>Delete</span><a href="#" title=""><i class="la la-trash-o"></i></a></li>
                                        </ul>
                                        </div>
                                        <div class="mp-col">
                                            <div class="mportolio"><img src="images/resource/p3.jpg" alt="" /><a href="#" title=""><i class="la la-search"></i></a></div>
                                            <ul class="action_job">
                                            <li><span>Edit</span><a href="#" title=""><i class="la la-pencil"></i></a></li>
                                            <li><span>Delete</span><a href="#" title=""><i class="la la-trash-o"></i></a></li>
                                        </ul>
                                        </div>
                                        <div class="mp-col">
                                            <div class="mportolio"><img src="images/resource/p4.jpg" alt="" /><a href="#" title=""><i class="la la-search"></i></a></div>
                                            <ul class="action_job">
                                            <li><span>Edit</span><a href="#" title=""><i class="la la-pencil"></i></a></li>
                                            <li><span>Delete</span><a href="#" title=""><i class="la la-trash-o"></i></a></li>
                                        </ul>
                                        </div>
                                    </div>
                                </div> --}}

                                <div class="border-title"><h3>Professional Skills</h3><a href="{{ route('candidate.skill.create') }}" title=""><i class="la la-plus"></i> Add Skills</a></div>
                                @if (!$user->skills->isEmpty())
                                    <div class="progress-sec">
                                        @foreach ($user->skills as $skill)
                                            <div class="progress-sec with-edit">
                                                <span>{{ $skill->skill }}</span>
                                                <div class="progressbar"> <div class="progress" style="width: {{ $skill->level }}%;"><span>{{ $skill->level }}%</span></div> </div>
                                                <ul class="action_job">
                                                    <li><span>Edit</span><a href="{{ route('candidate.skill.edit', $skill->id) }}" title=""><i class="la la-pencil"></i></a></li>
                                                    <li><span>Delete</span><a href="javascript:void(0)" class="btn-delete" data-form_id="skill-{{ $skill->id }}" title=""><i class="la la-trash-o"></i></a></li>
                                                </ul>
                                                <form id="skill-{{ $skill->id }}" action="{{ route('candidate.skill.destroy', $skill->id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                </form>
                                            </div>
                                        @endforeach
                                        
                                        {{-- <div class="progress-sec with-edit">
                                            <span>Production In Html</span>
                                            <div class="progressbar"> <div class="progress" style="width: 60%;"><span>60%</span></div> </div>
                                            <ul class="action_job">
                                                <li><span>Edit</span><a href="#" title=""><i class="la la-pencil"></i></a></li>
                                                <li><span>Delete</span><a href="#" title=""><i class="la la-trash-o"></i></a></li>
                                            </ul>
                                        </div>
                                        <div class="progress-sec with-edit">
                                            <span>Graphic Design</span>
                                            <div class="progressbar"> <div class="progress" style="width: 75%;"><span>75%</span></div> </div>
                                            <ul class="action_job">
                                                <li><span>Edit</span><a href="#" title=""><i class="la la-pencil"></i></a></li>
                                                <li><span>Delete</span><a href="#" title=""><i class="la la-trash-o"></i></a></li>
                                            </ul>
                                        </div> --}}
                                    </div>
                                @endif

                                <div class="border-title"><h3>Training</h3><a href="{{ route('candidate.training.create') }}" title=""><i class="la la-plus"></i> Add Training</a></div>

                                @if (!$user->trainings->isEmpty())
                                    <div class="edu-history-sec">
                                        @foreach ($user->trainings as $training)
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
                                                        {{-- <i>{{ $training->subject }}</i> --}}
                                                    </span>
                                                    @if (!empty($training->description))
                                                        <p>{{ $training->description }}</p>
                                                    @endif
                                                </div>
                                                <ul class="action_job">
                                                    <li><span>Edit</span><a href="{{ route('candidate.training.edit', $training->id) }}" title=""><i class="la la-pencil"></i></a></li>
                                                    <li><span>Delete</span><a href="javascript:void(0)" class="btn-delete" data-form_id="training-{{ $training->id }}" title=""><i class="la la-trash-o"></i></a></li>
                                                </ul>
                                                <form id="training-{{ $training->id }}" action="{{ route('candidate.training.destroy', $training->id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                </form>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                                
                                {{-- <div class="border-title"><h3>Professional Skills</h3><a href="#" title=""><i class="la la-plus"></i> Add Skills</a></div>
                                <div class="edu-history-sec">
                                    <div class="edu-history style2">
                                        <i></i>
                                        <div class="edu-hisinfo">
                                            <h3>Perfect Attendance Programs</h3>
                                            <i>2008 - 2012</i>
                                            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Proin a ipsum tellus. Interdum et malesuada fames ac ante ipsum primis in faucibus.</p>
                                        </div>
                                        <ul class="action_job">
                                            <li><span>Edit</span><a href="#" title=""><i class="la la-pencil"></i></a></li>
                                            <li><span>Delete</span><a href="#" title=""><i class="la la-trash-o"></i></a></li>
                                        </ul>
                                    </div>
                                    <div class="edu-history style2">
                                        <i></i>
                                        <div class="edu-hisinfo">
                                            <h3>Top Performer Recognition</h3>
                                            <i>2008 - 2012</i>
                                            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Proin a ipsum tellus. Interdum et malesuada fames ac ante ipsum primis in faucibus.</p>
                                        </div>
                                        <ul class="action_job">
                                            <li><span>Edit</span><a href="#" title=""><i class="la la-pencil"></i></a></li>
                                            <li><span>Delete</span><a href="#" title=""><i class="la la-trash-o"></i></a></li>
                                        </ul>
                                    </div>
                                    <div class="edu-history style2">
                                        <i></i>
                                        <div class="edu-hisinfo">
                                            <h3>King LLC</h3>
                                            <i>2008 - 2012</i>
                                            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Proin a ipsum tellus. Interdum et malesuada fames ac ante ipsum primis in faucibus.</p>
                                        </div>
                                        <ul class="action_job">
                                            <li><span>Edit</span><a href="#" title=""><i class="la la-pencil"></i></a></li>
                                            <li><span>Delete</span><a href="#" title=""><i class="la la-trash-o"></i></a></li>
                                        </ul>
                                    </div>
                                </div> --}}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

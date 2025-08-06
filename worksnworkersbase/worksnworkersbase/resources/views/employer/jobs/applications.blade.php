@extends('employer.layouts.main')
@section('title', 'Job Applicants - ' . $job->title)

@section('content')
    <section>
        <div class="block remove-top">
            <div class="container">
                <div class="row no-gape">
                    
                    @include('employer.layouts.templates.sidebar')

                    <div class="col-lg-9 column">
                        <div class="padding-left">
                            <div class="emply-resume-sec">
                                <h3>Applicants for - {{ $job->title }}</h3>
                                @if ($applicants->isEmpty())
                                    <p style="margin-left: 30px;">No Record Found.</p>
                                @else
                                    @foreach ($applicants as $applicant)
                                        <div class="emply-resume-list">
                                            <div class="emply-resume-thumb">
                                                <img src="{{ $applicant->candidate->image_thumb_path }}" alt="" />
                                            </div>
                                            <div class="emply-resume-info">
                                                <h3><a href="#" title="">{{ $applicant->candidate->name }}</a></h3>
                                                {{-- <span><i>UX / UI Designer</i> at Atract Solutions</span> --}}
                                                <p><i class="la la-map-marker"></i>{{ $applicant->candidate->address }}</p>
                                                <p><i class="la la-phone"></i>{{ $applicant->candidate->phone }}</p>
                                                <p><i class="la la-envelope"></i>{{ $applicant->candidate->email }}</p>
                                                @php
                                                    $statusArray = CommonHelper::jobApplicationStatusArray($applicant->status);
                                                @endphp
                                                <p class="{{ $statusArray['class'] }}">{{ $statusArray['text'] }}</p>
                                            </div>
                                            {{-- <div class="action-resume">
                                                <div class="action-center">
                                                    <span>Action <i class="la la-angle-down"></i></span>
                                                    <ul>
                                                        <li class="open-letter"><a href="#" title="">Cover Letter</a></li>
                                                        <li><a href="#" title="">Download CV</a></li>
                                                        <li><a href="#" title="">Linked-in Profile</a></li>
                                                        <li class="open-contact"><a href="#" title="">Send a Message</a></li>
                                                        <li><a href="#" title="">View Profile</a></li>
                                                    </ul>
                                                </div>
                                            </div> --}}

                                            <div class="del-resume-custom">
                                                <a href="{{ route('employer.jobs.job-application', $applicant->id) }}" title=""><i class="la la-eye"></i></a>
                                            </div>
                                        </div><!-- Emply List -->
                                    @endforeach
                                @endif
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
        .del-resume-custom {
            display: table-cell;
            vertical-align: middle;
        }
        .del-resume-custom > a {
            float: left;
            font-size: 18px;
            color: #999999;
            margin-left: 30px;
        }
    </style>
@endsection
@extends('employer.layouts.main')
@section('title', 'View Job')

@section('content')
    <section>
        <div class="block remove-top">
            <div class="container">
                <div class="row no-gape">
                    
                    @include('employer.layouts.templates.sidebar')

                    <div class="col-lg-9 column">
                        <div class="padding-left">
                            <div class="manage-jobs-sec">
                                <div class="border-title">
                                    <h3>{{ $job->title }}</h3>
                                    <a href="javascript:void(0)" class="btn-delete" data-form_id="job-{{ $job->id }}" title=""><i class="la la-trash-o"></i> Delete Job</a>
                                    <a href="{{ route('employer.jobs.edit', $job->id) }}" class="mr-4" title=""><i class="la la-pencil"></i> Edit Job</a>
                                    <a href="{{ route('employer.jobs.create') }}" class="mr-4" title=""><i class="la la-plus"></i> Post New Job</a>
                                    <form id="job-{{ $job->id }}" action="{{ route('employer.jobs.destroy', $job->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </div>
                                
                                <div class="job-details" style="padding-left: 30px;">
                                    <h3>Job Description</h3>
                                    {!! $job->description !!}

                                    <table class="table">
                                        <tr>
                                            <th>Category</th>
                                            <td>{{ $job->category->name }}</td>
                                        </tr>
                                        <tr>
                                            <th>Min. Salary</th>
                                            <td>{{ $job->min_salary }}</td>
                                        </tr>
                                        <tr>
                                            <th>Max. Salary</th>
                                            <td>{{ $job->max_salary }}</td>
                                        </tr>
                                        <tr>
                                            <th>Experience</th>
                                            <td>{{ $job->experience }} Months</td>
                                        </tr>
                                        <tr>
                                            <th>Location</th>
                                            <td>{{ $job->location }}</td>
                                        </tr>
                                        <tr>
                                            <th>Job Type</th>
                                            <td>{{ $job->job_type }}</td>
                                        </tr>
                                        <tr>
                                            <th>Job Description</th>
                                            <td>{!! $job->description !!}</td>
                                        </tr>
                                        <tr>
                                            <th>Job Specification</th>
                                            <td>{!! $job->job_specification !!}</td>
                                        </tr>
                                        <tr>
                                            <th>Job Level</th>
                                            <td>{{ $job->job_level }}</td>
                                        </tr>
                                        <tr>
                                            <th>Qualification</th>
                                            <td>{{ $job->qualification }}</td>
                                        </tr>
                                        <tr>
                                            <th>Gender</th>
                                            <td>{{ $job->gender }}</td>
                                        </tr>
                                        <tr>
                                            <th>Deadline</th>
                                            <td>{{ $job->deadline }}</td>
                                        </tr>
                                        <tr>
                                            <th>No. of Vacancy</th>
                                            <td>{{ $job->vacant_post }}</td>
                                        </tr>
                                        <tr>
                                            <th>Views</th>
                                            <td>{{ $job->views }}</td>
                                        </tr>
                                        <tr>
                                            <th>Status</th>
                                            <td>{{ $job->status == 0 ? 'Inactive' : 'Active' }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                   </div>
                </div>
            </div>
        </div>
    </section>
@endsection

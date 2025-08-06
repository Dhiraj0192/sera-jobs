@extends('employer.layouts.main')
@section('title', 'Manage Jobs')

@section('content')
    <section>
        <div class="block remove-top">
            <div class="container">
                <div class="row no-gape">
                    
                    @include('employer.layouts.templates.sidebar')

                    <div class="col-lg-9 column">
                        <div class="padding-left">
                            <div class="manage-jobs-sec">
                                <div class="border-title"><h3>Manage Jobs</h3><a href="{{ route('employer.jobs.create') }}" title=""><i class="la la-plus"></i> Post New Job</a></div>
                                <div class="extra-job-info">
                                    <span><i class="la la-clock-o"></i><strong>{{ $postedJobCount }}</strong> Job Posted</span>
                                    <span><i class="la la-file-text"></i><strong>{{ $totalApplicationCount }}</strong> Application</span>
                                    <span><i class="la la-users"></i><strong>{{ $activeJobCount }}</strong> Active Jobs</span>
                                </div>
                                @if ($jobs->isEmpty())
                                    <p style="margin-left: 30px;">No records found.</p>
                                @else
                                    <table>
                                        <thead>
                                            <tr>
                                                <td>Title</td>
                                                <td>Applications</td>
                                                <td>Created & Expires on</td>
                                                <td>Remaining position</td>
                                                <td>Status</td>
                                                <td>Action</td>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($jobs as $job)
                                                <tr>
                                                    <td>
                                                        <div class="table-list-title">
                                                            <h3><a href="{{ route('employer.jobs.show', $job->id) }}" title="">{{ $job->title }}</a></h3>
                                                            @if (!empty($job->location))
                                                                <span><i class="la la-map-marker"></i>{{ $job->location }}</span>
                                                            @endif
                                                        </div>
                                                    </td>
                                                    <td>
                                                        @if ($job->applications->count() > 0)
                                                            <a href="{{ route('employer.jobs.applications', $job->id) }}" class="applied-field">{{ $job->applications->count() }} Applied</a>
                                                        @else
                                                            <span class="applied-field">{{ $job->applications->count() }} Applied</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <span>{{ date('F j, Y', strtotime($job->created_at)) }}</span><br />
                                                        <span>{{ date('F j, Y', strtotime($job->deadline)) }}</span>

                                                        @if (date('Y-m-d') > $job->deadline)
                                                            <br />
                                                            <span class="badge badge-pill badge-danger text-white"> &nbsp; Expired &nbsp; </span>
                                                        @endif
                                                    </td>
                                                    <td>{{ $job->vacant_post - $job->acceptedApplications->count()}}</td>
                                                    <td>
                                                        @php
                                                            $status = CommonHelper::getJobStatus($job->status);
                                                        @endphp
                                                        <span class="status job {{ $status }}">{{ ucfirst($status) }}</span>
                                                    </td>
                                                    <td>
                                                        <ul class="action_job">
                                                            @if ($job->applications->count() > 0)
                                                                <li><span>View Job Applications</span><a href="{{ route('employer.jobs.applications', $job->id) }}" title=""><i class="la la-list"></i></a></li>
                                                            @endif

                                                            <li><span>View Job</span><a href="{{ route('employer.jobs.show', $job->id) }}" title=""><i class="la la-eye"></i></a></li>
                                                            <li><span>Edit</span><a href="{{ route('employer.jobs.edit', $job->id) }}" title=""><i class="la la-pencil"></i></a></li>
                                                            <li><span>Delete</span><a href="javascript:void(0);" class="btn-delete" data-form_id="job-{{$job->id}}" title=""><i class="la la-trash-o"></i></a></li>
                                                            @if ($job->status == 1)
                                                                <li><span>Close Job</span><a href="javascript:void(0);" class="btn-close-job" data-form_id="close-job-{{$job->id}}" title=""><i class="la la-times"></i></a></li>
                                                            @endif
                                                        </ul>
                                                        <form id="job-{{ $job->id }}" action="{{ route('employer.jobs.destroy', $job->id) }}" method="POST">
                                                            @csrf
                                                            @method('DELETE')
                                                        </form>
                                                        <form id="close-job-{{ $job->id }}" action="{{ route('employer.jobs.close', $job->id) }}" method="POST">
                                                            @csrf
                                                            @method('PATCH')
                                                        </form>
                                                    </td>
                                                </tr>
                                            @endforeach
                                            
                                        </tbody>
                                    </table>
                                    
                                    {{ $jobs->links('vendor.pagination.theme') }}

                                    {{-- <div class="pagination mt-0">
                                        <ul>
                                            <li class="prev"><a href=""><i class="la la-long-arrow-left"></i> Prev</a></li>
                                            <li><a href="">1</a></li>
                                            <li class="active"><a href="">2</a></li>
                                            <li><a href="">3</a></li>
                                            <li><span class="delimeter">...</span></li>
                                            <li><a href="">14</a></li>
                                            <li class="next"><a href="">Next <i class="la la-long-arrow-right"></i></a></li>
                                        </ul>
                                    </div> --}}
                                @endif
                            </div>
                        </div>
                   </div>
                </div>
            </div>
        </div>
    </section>
@endsection

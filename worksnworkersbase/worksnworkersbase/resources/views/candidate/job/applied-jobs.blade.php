@extends('candidate.layouts.main')
@section('title', 'Applied Jobs')

@section('content')
    <section>
        <div class="block remove-top">
            <div class="container">
                <div class="row no-gape">
                    
                    @include('candidate.layouts.templates.sidebar')
                    
                    <div class="col-lg-9 column">
                        <div class="padding-left">
                            <div class="manage-jobs-sec">
                                <h3>Applied Jobs</h3>
                                @if ($appliedJobs->isEmpty())
                                    <p style="margin-left: 30px;">No Record Found.</p>
                                @else
                                    <table>
                                        <thead>
                                            <tr>
                                                <td>Applied Job</td>
                                                <td>Position</td>
                                                <td>Date</td>
                                                {{-- <td></td> --}}
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($appliedJobs as $appliedJob)
                                                <tr>
                                                    <td>
                                                        <div class="table-list-title">
                                                            <i>{{ $appliedJob->job->employer->name }}</i><br />
                                                            <span><i class="la la-map-marker"></i>{{ $appliedJob->job->location }}</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="table-list-title">
                                                            <h3><a href="{{ route('job.show', $appliedJob->job->slug) }}" target="_blank" title="">{{ $appliedJob->job->title }}</a></h3>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span>{{ $appliedJob->created_at }}</span><br />
                                                    </td>
                                                    {{-- <td>
                                                        <ul class="action_job">
                                                            <li><span>Delete</span><a href="#" title=""><i class="la la-trash-o"></i></a></li>
                                                        </ul>
                                                    </td> --}}
                                                </tr>
                                            @endforeach
                                            
                                        </tbody>
                                    </table>
                                @endif
                                
                                {{ $appliedJobs->links('vendor.pagination.theme') }}
                            </div>
                        </div>
                   </div>
                </div>
            </div>
        </div>
    </section>
@endsection

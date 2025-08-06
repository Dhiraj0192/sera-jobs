@extends('candidate.layouts.main')
@section('title', 'Shortlisted Jobs')

@section('content')
    <section>
        <div class="block remove-top">
            <div class="container">
                <div class="row no-gape">
                    
                    @include('candidate.layouts.templates.sidebar')
                    
                    <div class="col-lg-9 column">
                        <div class="padding-left">
                            <div class="manage-jobs-sec">
                                <div class="border-title"><h3>Wishlists </h3></div>

                                @if ($shortListedJobs->isEmpty())
                                    <p style="margin-left: 30px;">No Record Found.</p>
                                @else
                                    @foreach ($shortListedJobs as $shortListedJob)
                                        <div class="job-listing wtabs">
                                            <div class="job-title-sec">
                                                <div class="c-logo px-4"> <img src="{{ $shortListedJob->job->employer->image_thumb_path }}" alt="" /> </div>
                                                <h3><a href="{{ route('job.show', $shortListedJob->job->slug) }}" target="_blank" title="">{{ $shortListedJob->job->title }}</a></h3>
                                                <span>{{ $shortListedJob->job->employer->name }}</span>
                                                <div class="job-lctn">
                                                    {{ date('F j, Y', strtotime($shortListedJob->job->created_at)) }}
                                                    @if (date('Y-m-d') > $shortListedJob->job->deadline)
                                                        <span class="badge badge-pill badge-danger text-white" style="float: none;"> &nbsp; Expired &nbsp; </span>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="job-list-del">
                                                <a href="javascript:void(0)" class="btn-delete" data-form_id="shortlist-{{ $shortListedJob->id }}" title=""><i class="la la-trash-o"></i></a>
                                            </div>
                                        </div><!-- Job -->

                                        <form action="{{ route('candidate.shortlist.destroy', $shortListedJob->id) }}" method="POST" id="shortlist-{{ $shortListedJob->id }}" class="d-none">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    @endforeach
                                @endif
                                
                                
                                {{ $shortListedJobs->links('vendor.pagination.theme') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

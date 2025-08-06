@extends('frontend.layouts.main')
@section('title', 'Jobs')

@section('content')
    <section id="scroll-here">
        <div class="block remove-top">
            <div class="container">
                <div class="row no-gape">
                    
                    @include('frontend.layouts.templates.search-side-bar')

                    <div class="col-lg-9 column">
                        <div class="modrn-joblist np">
                            <div class="filterbar">
                                <h5>{{ $jobs->count() }} {{ request()->has('type') ? ucfirst(request()->type) : '' }} {{ $jobs->count() > 1 ? 'Jobs & Vacancies' : 'Job & Vacancy'}}</h5>
                            </div>
                        </div><!-- MOdern Job LIst -->
                        <div class="job-list-modern">
                            <div class="job-listings-sec no-border">
                                @if ($jobs->isEmpty())
                                    <p>No Record Found.</p>
                                @else
                                    @foreach ($jobs as $job)
                                    @php
                                        $dbJob = App\Models\Job::find($job->id);
                                    @endphp
                                        <div class="job-listing wtabs slide-up-effect">
                                            <div class="job-title-sec">
                                                <div class="c-logo px-4"> <img src="{{ $dbJob->employer->image_thumb_path }}" alt="" /> </div>
                                                <h3><a href="{{ route('job.show', $dbJob->slug) }}" title="">{{ $dbJob->title }}</a></h3>
                                                <span>{{ $dbJob->employer->name }}</span>
                                                <div class="job-lctn"><i class="la la-map-marker"></i>{{ $dbJob->location }}</div>
                                            </div>
                                            <div class="job-style-bx">
                                                <span class="job-is ft">{{ $dbJob->job_type }}</span>
                                                {{-- <span class="fav-job"><i class="la la-heart-o"></i></span> --}}
                                                <i>{{ CommonHelper::time_elapsed_string($dbJob->created_at) }}</i>
                                            </div>
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                            
                            {{ $jobs->appends(request()->input())->links('vendor.pagination.theme') }}

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('scripts')
    <script src="{{ asset('frontend/js/jquery.scrollbar.min.js') }}" type="text/javascript"></script>
    <script>
        // submit filter options
        $('.btn-filter').click(function(){
            var currentUrl = '{{ Request::url() }}';
            var params = '';

            var options = [];
            options['category'] = '';
            options['job_type'] = '';
            options['salary'] = '';
            options['job_level'] = '';
            options['experience'] = '';
            options['qualification'] = '';

            $('#sidebar-filter-options input:checked').each(function() {
                switch($(this).attr('name')){
                    case 'category':
                        options['category'] += $(this).attr('value') + ',';
                    break;
                    case 'job_type':
                        options['job_type'] += $(this).attr('value') + ',';
                    break;
                    case 'salary':
                        options['salary'] += $(this).attr('value') + ',';
                    break;
                    case 'job_level':
                        options['job_level'] += $(this).attr('value') + ',';
                    break;
                    case 'experience':
                        options['experience'] += $(this).attr('value') + ',';
                    break;
                    case 'qualification':
                        options['qualification'] += $(this).attr('value') + ',';
                    break;
                }
            });
            console.log(options);

            for (var key in options) {
                if (options.hasOwnProperty(key)){
                    if(options[key]){
                        if(!params){
                            params = '?';
                        }else{
                            params += '&';
                        }

                        params += key + '=' + options[key].substring(0, options[key].length-1);
                    }
                }
            }

            currentUrl = currentUrl + params;

            window.location.replace(currentUrl);
        });
    </script>
@endsection

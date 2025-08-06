@extends('frontend.layouts.main')
@section('title', 'Home')

@section('content')
    <section id="scroll-here" style="visibility:hidden;">
    </section>

    

    <section>
        <div class="block pt-4 pb-5">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="heading pt-4">
                            <h2>Popular Categories</h2>
                            <span>{{ $activeJobsCount }} {{ $activeJobsCount > 1 ? 'jobs' : 'job' }} available.</span>
                        </div><!-- Heading -->
                        @if ($popularCategories->isEmpty())
                            <div class="cat-sec">
                                <div class="row no-gape">
                                    <div class="col-lg-12 text-center">
                                        <p>No Record Found.</p>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="cat-sec">
                                <div class="row no-gape">
                                    @php
                                        $i = 0;
                                    @endphp
                                    @foreach ($popularCategories as $popularCategory)
                                        <div class="col-lg-3 col-md-3 col-sm-6">
                                            <div class="p-category slide-up-effect">
                                                <a href="{{ route('job.index', ['category' => $popularCategory->id]) }}"
                                                    title="">
                                                    @if (!empty($popularCategory->image) && Storage::disk('uploads')->exists($popularCategory->image))
                                                        <img src="{{ $popularCategory->image_path }}"
                                                            alt="{{ $popularCategory->name }}"
                                                            style="max-width: 70px; margin-top: 10px; margin-bottom: 5px;">
                                                    @else
                                                        <i class="la la-image"></i>
                                                        {{-- <i class="la la-tag"></i> --}}
                                                    @endif
                                                    <span>{{ $popularCategory->name }}</span>
                                                    <p>({{ $popularCategory->active_jobs->count() }} open positions)</p>
                                                </a>
                                            </div>
                                        </div>
                                        @php
                                            $i++;
                                        @endphp
                                        @if ($i % 4 == 0 && $popularCategories->count() > $i)
                                </div>
                            </div>
                            <div class="cat-sec">
                                <div class="row no-gape">
                        @endif
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
            <div class="col-lg-12">
                <div class="browse-all-cat">
                    <a href="{{ route('category.index') }}" title="">Browse All Categories</a>
                </div>
            </div>
        </div>
        </div>
        </div>
    </section>

    {{-- portal area --}}
    <div class="portal-area pb-70">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="portal-item">
                        <div class="row">
                            <div class="col-lg-7">
                                <img src="{{ asset('frontend/images/1.jpg') }}" alt="Portal">
                            </div>
                            <div class="col-lg-5">
                                <img src="{{ asset('frontend/images/2.jpg') }}" alt="Portal">
                            </div>
                        </div>
                        <div class="portal-trusted">
                            <span>100% Trusted</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="portal-item portal-right">
                        <h2>Job &amp; Internship</h2>
                        <p>Work & Workers is a reliable certified employment agency and online job portal to help workers find employment and employers find workers. It can provide you with opportunities to land a job that's right for you.</p>
                        <div class="common-btn">
                            <a class="login-btn" href="{{ route('employer.jobs.create') }}">
                                Post a Job
                                <i class="la la-angle-right"></i>
                            </a>
                            <a class="sign-up-btn" href="{{ route('candidate.dashboard') }}">
                                Apply Now
                                <i class="la la-angle-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>



    {{-- new recent jobs section --}}
    @php
    $job_type = App\Helpers\OptionHelper::getJobTypes();
    @endphp

    {{-- Recent Jobs with filter tabs --}}
    @if (!$recentJobs->isEmpty())
        <section>
            <div class="block pt-4 pb-5">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="heading">
                                <h2>Recent Jobs</h2>
                                <span>{{ $recentJobs->count() }} {{ $recentJobs->count() > 1 ? 'jobs' : 'job' }}
                                    available.</span>
                            </div><!-- Heading -->

                            {{-- Grid View Customized Start , old design --}}
                            {{-- <div class="job-grid-sec">
                                <div class="row">
                                    @foreach ($recentJobs as $recentJob)
                                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                            <div class="job-grid border slide-up-effect">
                                                <div class="row">
                                                    <div class="col-4">
                                                        <div class="c-logo mt-2 border-dotted" style="width: auto;">
                                                            <img src="{{ $recentJob->employer->image_thumb_path }}"
                                                                alt="" style="max-width: 80px;">
                                                        </div>
                                                    </div>
                                                    <div class="col-8">
                                                        <div class="job-title-sec">
                                                            <h3 class="mt-3"><a
                                                                    href="{{ route('job.show', $recentJob->slug) }}"
                                                                    title="">{{ $recentJob->title }}</a></h3>
                                                            <span>{{ $recentJob->employer->name }}</span>
                                                        </div>
                                                        <span class="job-lctn"><i class="la la-map-marker"></i>
                                                            {{ $recentJob->location }}</span>
                                                        <a class="btn-view-job"
                                                            href="{{ route('job.show', $recentJob->slug) }}"
                                                            title="">View Job</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div> --}}
                            {{-- Grid View Customized End --}}

                            <div class="row" data-aos="fade-up">
                                <div class="col-lg-12 d-flex justify-content-center sorting-menu">
                                    <ul id="portfolio-flters">
                                        <li data-filter="*" class="filter-active">All</li>
                                        @foreach ($job_type as $type)
                                            @php
                                                $slug = App\Helpers\CommonHelper::slug($type);
                                            @endphp
                                            <li data-filter=".{{ $slug }}">{{ $type }}</li>
                                        @endforeach

                                        {{-- <li data-filter=".filter-feat">Featured</li>
                                        <li data-filter=".filter-recent">Recent</li>
                                        <li data-filter=".filter-full">Full Time</li>
                                        <li data-filter=".filter-part">Part Time</li> --}}

                                    </ul>
                                </div>
                            </div>

                            <div class="row portfolio-container" data-aos="fade-up" data-aos-delay="100">
                                @if ($recentJobs)
                                    @foreach ($recentJobs as $recentJob)
                                        @php
                                            $slug = App\Helpers\CommonHelper::slug($recentJob->job_type);
                                            
                                            $min_salary = $max_salary = $salary_range = '';
                                            if ($recentJob->min_salary) {
                                                $min_salary = 'Rs. ' . $recentJob->min_salary;
                                            }
                                            if ($recentJob->max_salary) {
                                                $max_salary = 'Rs. ' . $recentJob->max_salary;
                                            }
                                            $salary_range = $min_salary . ' - ' . $max_salary;
                                        @endphp
                                        <div class="col-md-6 col-lg-6 portfolio-item {{ $slug }}">
                                            <div class="job-item">
                                                <img src="{{ $recentJob->employer->image_thumb_path }}" alt=""
                                                    width="70px;">

                                                <div class="job-inner align-items-center">
                                                    <div class="job-inner-left">
                                                        <h3><a
                                                                href="{{ route('job.show', $recentJob->slug) }}">{{ mb_strimwidth($recentJob->title,0,65,'...') }}</a>
                                                        </h3>
                                                        <a class="company"
                                                            href="{{ route('company.show', $recentJob->employer->id) }}">{{ $recentJob->employer->name }}</a>
                                                        <ul>
                                                            <li><i class="la la-money"></i> {{ $salary_range }}</li>
                                                            <li><i class="la la-map-marker la-lg"></i>
                                                                {{ $recentJob->location }}</li>
                                                            <li><i class="la la-level-up la-lg"></i>
                                                                {{ $recentJob->job_level }}</li>
                                                            {{-- <li><i class="la la-user la-lg"></i> {{ $recentJob->gender }} --}}
                                                            </li>
                                                        </ul>

                                                    </div>


                                                    <div class="job-inner-right">
                                                        <ul>
                                                            <li><a href="{{ route('job.show', $recentJob->slug) }}">Apply
                                                                    Job</a>
                                                            </li>
                                                            <li><span>{{ $recentJob->job_type }}</span></li>
                                                        </ul>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                @endif

                            </div>

                            {{-- ends --}}
                        </div>

                        <div class="col-lg-12">
                            <div class="browse-all-cat">
                                <a href="{{ route('job.index', ['type' => 'recent']) }}" title="">View all Recent
                                    Jobs</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif


    {{-- job available section --}}
    <section>
        <div class="counter-area pt-5 pb-5">
            <div class="container">
                <div class="row">
                    <div class="col-6 col-sm-3 col-lg-3">
                        <div class="counter-item">
                            <i class="la la-envelope-o"></i>
                            <h3><span id="counter_1" class="">{{ $activeJobsCount }}</span>
                                <span class="target">+</span>
                            </h3>
                            <p>Job Available</p>
                        </div>
                    </div>

                    <?php 
                    if($cv_total > 0)
                    {
                        $cv_total = $cv_total + 436;
                    }else{
                        $cv_total = $cv_total + 436;
                    }

                    ?>
                    <div class="col-6 col-sm-3 col-lg-3">
                        <div class="counter-item">
                            <i class="la la-file"></i>
                            <h3><span id="counter_2" class="">{{ $cv_total }}</span>
                                <span class="target">+</span>
                            </h3>
                            <p>CV Submitted</p>
                        </div>
                    </div>

                    <div class="col-6 col-sm-3 col-lg-3">
                        <div class="counter-item">
                            <i class="la la-industry"></i>
                            <h3><span id="counter_3" class="">{{ $total_comp }}</span>
                                <span class="target">+</span>
                            </h3>
                            <p>Companies</p>
                        </div>
                    </div>

                    <?php 
                    if($acceptedJobApplicationCount > 0)
                    {
                        $acceptedJobApplicationCount = $acceptedJobApplicationCount + 328;
                    }else{
                        $acceptedJobApplicationCount = $acceptedJobApplicationCount + 328;
                    }

                    ?>

                    <div class="col-6 col-sm-3 col-lg-3">
                        <div class="counter-item">
                            <i class="la la-check"></i>
                            <h3><span id="counter_4{{ $acceptedJobApplicationCount == 0 ? '-' : '' }}"
                                    class="">{{ $acceptedJobApplicationCount }}</span>
                                <span class="target">+</span>
                            </h3>
                            <p>Accepted Job Applications </p>
                        </div>
                    </div>



                </div>
            </div>
        </div>

    </section>

    {{-- popular area --}}
    <section>
    <div class="popular-area pt-100 pb-70 ">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="popular-item">
                        <div class="row align-items-center">
                            <div class="col-lg-7">
                                <img src="{{ asset('frontend/images/3.jpg') }}" alt="Popular">
                            </div>
                            <div class="col-lg-5">
                                <div class="practice-inner">
                                    <img src="{{ asset('frontend/images/4.jpg') }}" alt="Popular">
                                    <img src="{{ asset('frontend/images/5.jpg') }}" alt="Popular">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="popular-item popular-right">
                        <div class="section-title text-left">
                            <h2>Why WorknWorkers?</h2>
                        </div>
                        <p></p>
                        <div class="row popular-wrap">
                            <div class="col-sm-6 col-lg-6">
                                <ul>
                                    <li>
                                        <i class="la la-money"></i>
                                        Cost &amp; Time Saving
                                    </li>
                                    <li>
                                        <i class="la la-users"></i>Student Internship
                                    </li>
                                </ul>
                            </div>
                            <div class="col-sm-6 col-lg-6">
                                <ul>
                                    <li>
                                        <i class="la la-industry"></i>
                                        Extended Reach
                                    </li>
                                    <li>
                                        <i class="la la-briefcase"></i>
                                        Access to talent networks
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

    {{-- Premium Jobs --}}
    @if (!$premiumJobs->isEmpty())
        <section>
            <div class="block pt-4 pb-5">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="heading">
                                <h2>Premium Jobs</h2>
                                <span>{{ $premiumJobs->count() }} {{ $premiumJobs->count() > 1 ? 'jobs' : 'job' }}
                                    available.</span>
                            </div><!-- Heading -->

                            {{-- Grid View Customized Start --}}
                            <div class="job-grid-sec">
                                <div class="row">
                                    @foreach ($premiumJobs as $premiumJob)
                                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                            <div class="job-grid border slide-up-effect">
                                                <div class="row">
                                                    <div class="col-4">
                                                        <div class="c-logo mt-2 border-dotted" style="width: auto;">
                                                            <img src="{{ $premiumJob->employer->image_thumb_path }}"
                                                                alt="" style="max-height: 115px;">
                                                        </div>
                                                    </div>
                                                    <div class="col-8">
                                                        <div class="job-title-sec">
                                                            <h3 class="mt-3"><a
                                                                    href="{{ route('job.show', $premiumJob->slug) }}"
                                                                    title="">{{ $premiumJob->title }}</a></h3>
                                                            <span>{{ $premiumJob->employer->name }}</span>
                                                        </div>
                                                        <span class="job-lctn"><i class="la la-map-marker"></i>
                                                            {{ $premiumJob->location }}</span>
                                                        <a class="btn-view-job"
                                                            href="{{ route('job.show', $premiumJob->slug) }}"
                                                            title="">Apply Job</a>
                                                    </div>
                                                </div>
                                            </div><!-- JOB Grid -->
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            {{-- Grid View Customized End --}}
                        </div>

                        <div class="col-lg-12">
                            <div class="browse-all-cat">
                                <a href="{{ route('job.index', ['type' => 'premium']) }}" title="">View all Premium
                                    Jobs</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- Internship Jobs --}}
    @if (!$internshipJobs->isEmpty())
        <section>
            <div class="block pt-4 pb-5">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="heading">
                                <h2>Internship</h2>
                                <span>{{ $internshipJobs->count() }} {{ $internshipJobs->count() > 1 ? 'jobs' : 'job' }}
                                    available.</span>
                            </div><!-- Heading -->

                            {{-- Grid View Customized Start --}}
                            <div class="job-grid-sec">
                                <div class="row">
                                    @foreach ($internshipJobs as $internship)
                                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                            <div class="job-grid border slide-up-effect">
                                                <div class="row">
                                                    <div class="col-4">
                                                        <div class="c-logo mt-2 border-dotted" style="width: auto;">
                                                            <img src="{{ $internship->employer->image_thumb_path }}"
                                                                alt="" style="max-height: 115px;">
                                                        </div>
                                                    </div>
                                                    <div class="col-8">
                                                        <div class="job-title-sec">
                                                            <h3 class="mt-3"><a
                                                                    href="{{ route('job.show', $internship->slug) }}"
                                                                    title="">{{ $internship->title }}</a></h3>
                                                            <span>{{ $internship->employer->name }}</span>
                                                        </div>
                                                        <span class="job-lctn"><i class="la la-map-marker"></i>
                                                            {{ $internship->location }}</span>
                                                        <a class="btn-view-job"
                                                            href="{{ route('job.show', $internship->slug) }}"
                                                            title="">Apply Job</a>
                                                    </div>
                                                </div>
                                            </div><!-- JOB Grid -->
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            {{-- Grid View Customized End --}}
                        </div>

                        <div class="col-lg-12">
                            <div class="browse-all-cat">
                                <a href="{{ route('job.index', ['job_type' => 'internship']) }}" title="">View all
                                    Internship Jobs</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- Recent Jobs by Company --}}
    @if (!$recentEmployersJobs->isEmpty() && 0)
        <section>
            @foreach ($recentEmployersJobs as $recentEmployer)
                @if (!$recentEmployer->recent_active_jobs->isEmpty())
                    <div class="block pt-4 pb-5">
                        <div class="container">
                            <div class="row">
                                <div class="col-lg-12">
                                    {{-- <div class="heading">
                                        <h2>Recent Jobs By Companies</h2>
                                    </div><!-- Heading --> --}}
                                    <div class="heading">
                                        <h2>Recent Jobs By {{ $recentEmployer->name }}</h2>
                                        <span>{{ $recentEmployer->recent_active_jobs->count() }}
                                            {{ $recentEmployer->recent_active_jobs->count() > 1 ? 'jobs' : 'job' }}
                                            available.</span>
                                    </div><!-- Heading -->

                                    {{-- <div class="border-title">
                                        <div class="job-single-head3 emplye pb-0">
                                            <div class="job-thumb" style="width: 100px;">
                                                <img src="{{ $recentEmployer->image_thumb_path }}" class="img-fluid" alt="">
                                            </div>
                                            <div class="job-single-info3">
                                                <h3>{{ $recentEmployer->name }}</h3>
                                                <span><i class="la la-map-marker"></i>{{ $recentEmployer->address }}</span>
                                            </div>
                                        </div>
                                    </div> --}}

                                    {{-- List View Start --}}
                                    {{-- <div class="job-listings-sec">
                                        @foreach ($recentEmployer->recent_active_jobs as $recentJob)
                                            <div class="job-listing">
                                                <div class="job-title-sec px-4">
                                                    <h3><a href="{{ route('job.show', $recentJob->slug) }}" title="">{{ $recentJob->title }}</a></h3>
                                                    <span>{{ $recentJob->employer->name }}</span>
                                                </div>
                                                <span class="job-lctn"><i class="la la-map-marker"></i>{{ $recentJob->location }}</span>
                                                <span class="job-is ft">{{ $recentJob->job_type }}</span>
                                            </div><!-- Job -->
                                        @endforeach
                                    </div> --}}
                                    {{-- List View End --}}

                                    {{-- Grid View Start --}}
                                    {{-- <div class="job-grid-sec">
                                        <div class="row">
                                            @foreach ($recentEmployer->recent_active_jobs as $recentJob)
                                                <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                                    <div class="job-grid border">
                                                        <div class="job-title-sec pt-3">
                                                            <h3><a href="{{ route('job.show', $recentJob->slug) }}" title="">{{ $recentJob->title }}</a></h3>
                                                            <span>{{ $recentJob->employer->name }}</span>
                                                        </div>
                                                        <span class="job-lctn"><i class="la la-map-marker"></i> {{ $recentJob->location }}</span>
                                                        <a class="btn-view-job" href="{{ route('job.show', $recentJob->slug) }}" title="">View Job</a>
                                                    </div><!-- JOB Grid -->
                                                </div>
                                            @endforeach
                                        </div>
                                    </div> --}}
                                    {{-- Grid View End --}}

                                    {{-- Grid View Customized Start --}}
                                    <div class="job-grid-sec">
                                        <div class="row">
                                            @foreach ($recentEmployer->recent_active_jobs as $recentJob)
                                                <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                                    <div class="job-grid border slide-up-effect">
                                                        <div class="row">
                                                            <div class="col-4">
                                                                <div class="c-logo mt-2 border-dotted"
                                                                    style="width: auto;">
                                                                    <img src="{{ $recentJob->employer->image_thumb_path }}"
                                                                        alt="" style="max-height: 115px;">
                                                                </div>
                                                            </div>
                                                            <div class="col-8">
                                                                <div class="job-title-sec">
                                                                    <h3 class="mt-3"><a
                                                                            href="{{ route('job.show', $recentJob->slug) }}"
                                                                            title="">{{ $recentJob->title }}</a>
                                                                    </h3>
                                                                    <span>{{ $recentJob->employer->name }}</span>
                                                                </div>
                                                                <span class="job-lctn"><i class="la la-map-marker"></i>
                                                                    {{ $recentJob->location }}</span>
                                                                <a class="btn-view-job"
                                                                    href="{{ route('job.show', $recentJob->slug) }}"
                                                                    title="">Apply Job</a>
                                                            </div>
                                                        </div>

                                                    </div><!-- JOB Grid -->
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    {{-- Grid View Customized End --}}
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            @endforeach
        </section>
    @endif

    {{-- Recent Jobs by Category --}}
    @if (!$recentCategoriesJobs->isEmpty() && 0)
        <section>
            <div class="block pt-0 pb-5">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            {{-- <div class="heading">
                                <h2>Recent Jobs By Categories</h2>
                            </div><!-- Heading --> --}}

                            @foreach ($recentCategoriesJobs as $recentCategory)
                                @if (!$recentCategory->recent_active_jobs->isEmpty())
                                    <div class="border-title">
                                        <h3 class="pl-0">{{ $recentCategory->name }}</h3>
                                    </div>

                                    {{-- List View Start --}}
                                    {{-- <div class="job-listings-sec">
                                        @foreach ($recentCategory->recent_active_jobs as $recentJob)
                                            <div class="job-listing">
                                                <div class="job-title-sec">
                                                    <div class="c-logo px-4"> <img src="{{ $recentJob->employer->image_thumb_path }}" alt="" /> </div>
                                                    <h3><a href="{{ route('job.show', $recentJob->slug) }}" title="">{{ $recentJob->title }}</a></h3>
                                                    <span>{{ $recentJob->employer->name }}</span>
                                                </div>
                                                <span class="job-lctn"><i class="la la-map-marker"></i>{{ $recentJob->location }}</span>
                                                <span class="job-is ft">{{ $recentJob->job_type }}</span>
                                            </div><!-- Job -->
                                        @endforeach
                                    </div> --}}
                                    {{-- List View End --}}

                                    {{-- Grid View Start --}}
                                    {{-- <div class="job-grid-sec">
                                        <div class="row">
                                            @foreach ($recentCategory->recent_active_jobs as $recentJob)
                                                <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                                    <div class="job-grid border">
                                                        <div class="job-title-sec">
                                                            <div class="c-logo mt-4">
                                                                <img src="{{ $recentJob->employer->image_thumb_path }}" alt="" style="max-height: 115px;">
                                                            </div>
                                                            <h3><a href="{{ route('job.show', $recentJob->slug) }}" title="">{{ $recentJob->title }}</a></h3>
                                                            <span>{{ $recentJob->employer->name }}</span>
                                                        </div>
                                                        <span class="job-lctn">{{ $recentJob->location }}</span>
                                                        <a href="{{ route('job.show', $recentJob->slug) }}" title="">APPLY NOW</a>
                                                    </div><!-- JOB Grid -->
                                                </div>
                                            @endforeach
                                        </div>
                                    </div> --}}
                                    {{-- Grid View End --}}

                                    {{-- Grid View Customized Start --}}
                                    <div class="job-grid-sec">
                                        <div class="row">
                                            @foreach ($recentCategory->recent_active_jobs as $recentJob)
                                                <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                                    <div class="job-grid border slide-up-effect">
                                                        <div class="row">
                                                            <div class="col-4">
                                                                <div class="c-logo mt-2 border-dotted"
                                                                    style="width: auto;">
                                                                    <img src="{{ $recentJob->employer->image_thumb_path }}"
                                                                        alt="" style="max-height: 115px;">
                                                                </div>
                                                            </div>
                                                            <div class="col-8">
                                                                <div class="job-title-sec">
                                                                    <h3 class="mt-3"><a
                                                                            href="{{ route('job.show', $recentJob->slug) }}"
                                                                            title="">{{ $recentJob->title }}</a>
                                                                    </h3>
                                                                    <span>{{ $recentJob->employer->name }}</span>
                                                                </div>
                                                                <span class="job-lctn"><i class="la la-map-marker"></i>
                                                                    {{ $recentJob->location }}</span>
                                                                <a class="btn-view-job"
                                                                    href="{{ route('job.show', $recentJob->slug) }}"
                                                                    title="">Apply Job</a>
                                                            </div>
                                                        </div>

                                                    </div><!-- JOB Grid -->
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    {{-- Grid View Customized End --}}
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif



    {{-- Top Hiring Companies --}}
    @if (!$recentEmployersJobs->isEmpty())
        <section>
            <div class="block pt-4 pb-2">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="heading">
                                <h2>Top Hiring Companies</h2>
                            </div><!-- Heading -->
                            <div class="top-company-sec">
                                <div class="row" id="companies-carousel-custom">
                                    @php
                                        $slider_increment = $recentEmployersJobs->count();
                                        $slider_count = 0;
                                    @endphp
                                    @while ($slider_count < 10)
                                        @foreach ($recentEmployersJobs as $recentEmployer)
                                            <div class="col-lg-3">
                                                <div class="top-compnay style2 slide-up-effect">
                                                    <img class="btn-action cursor-pointer"
                                                        src="{{ $recentEmployer->image_thumb_path }}"
                                                        data-url="{{ route('company.show', $recentEmployer->id) }}"
                                                        alt="" />
                                                    <h3>{{ $recentEmployer->name }}</h3>

                                                    <a href="{{ route('company.show', $recentEmployer->id) }}"
                                                        class="">Hiring</a>
                                                </div><!-- Top Company -->
                                            </div>
                                        @endforeach
                                        @php
                                            $slider_count += $slider_increment;
                                        @endphp
                                    @endwhile
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif






    @if (!Auth::check())
        <section>
            <div class="block double-gap-top double-gap-bottom">
                <div data-velocity="-.1"
                    style="background: url({{ asset('frontend/images/resource/parallax1.jpg') }}) repeat scroll 50% 422.28px transparent;"
                    class="parallax scrolly-invisible layer color"></div><!-- PARALLAX BACKGROUND IMAGE -->
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="simple-text-block">
                                <h3>Free Online CV</h3>
                                <span>Create your CV in minutes with {{ config('app.name') }}!</span>
                                <a href="{{ route('upload-cv') }}" title="">Create a Free CV</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif


    @if (!$featuredJobs->isEmpty())
        <section>
            <div class="block pb-5 {{ Auth::check() ? 'pt-4' : '' }}">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="heading">
                                <h2>Featured Jobs</h2>
                                <span>{{ $featuredJobs->count() }} {{ $featuredJobs->count() > 1 ? 'jobs' : 'job' }}
                                    available.</span>
                            </div><!-- Heading -->
                            {{-- List View Start --}}
                            {{-- <div class="job-listings-sec">
                                @foreach ($featuredJobs as $featuredJob)
                                    <div class="job-listing">
                                        <div class="job-title-sec">
                                            <div class="c-logo px-4"> <img src="{{ $featuredJob->employer->image_thumb_path }}" alt="" /> </div>
                                            <h3><a href="{{ route('job.show', $featuredJob->slug) }}" title="">{{ $featuredJob->title }}</a></h3>
                                            <span>{{ $featuredJob->employer->name }}</span>
                                        </div>
                                        <span class="job-lctn"><i class="la la-map-marker"></i>{{ $featuredJob->location }}</span>
                                        <span class="job-is ft">{{ $featuredJob->job_type }}</span>
                                    </div><!-- Job -->
                                @endforeach
                            </div> --}}
                            {{-- List View End --}}

                            {{-- Grid View Start --}}
                            {{-- <div class="job-grid-sec">
                                <div class="row">
                                    @foreach ($featuredJobs as $featuredJob)
                                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                            <div class="job-grid border">
                                                <div class="job-title-sec">
                                                    <div class="c-logo mt-4">
                                                        <img src="{{ $featuredJob->employer->image_thumb_path }}" alt="" style="max-height: 115px;">
                                                    </div>
                                                    <h3><a href="{{ route('job.show', $featuredJob->slug) }}" title="">{{ $featuredJob->title }}</a></h3>
                                                    <span>{{ $featuredJob->employer->name }}</span>
                                                </div>
                                                <span class="job-lctn"><i class="la la-map-marker"></i> {{ $featuredJob->location }}</span>
                                                <a class="btn-view-job" href="{{ route('job.show', $featuredJob->slug) }}" title="">View Job</a>
                                            </div><!-- JOB Grid -->
                                        </div>
                                    @endforeach
                                </div>
                            </div> --}}
                            {{-- Grid View End --}}

                            {{-- Grid View Customized Start --}}
                            <div class="job-grid-sec">
                                <div class="row">
                                    @foreach ($featuredJobs as $featuredJob)
                                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                            <div class="job-grid border slide-up-effect">
                                                <div class="row">
                                                    <div class="col-4">
                                                        <div class="c-logo mt-2 border-dotted" style="width: auto;">
                                                            <img src="{{ $featuredJob->employer->image_thumb_path }}"
                                                                alt="" style="max-height: 115px;">
                                                        </div>
                                                    </div>
                                                    <div class="col-8">
                                                        <div class="job-title-sec">
                                                            <h3 class="mt-3"><a
                                                                    href="{{ route('job.show', $featuredJob->slug) }}"
                                                                    title="">{{ $featuredJob->title }}</a></h3>
                                                            <span>{{ $featuredJob->employer->name }}</span>
                                                        </div>
                                                        <span class="job-lctn"><i class="la la-map-marker"></i>
                                                            {{ $featuredJob->location }}</span>
                                                        <a class="btn-view-job"
                                                            href="{{ route('job.show', $featuredJob->slug) }}"
                                                            title="">Apply Job</a>
                                                    </div>
                                                </div>
                                            </div><!-- JOB Grid -->
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            {{-- Grid View Customized End --}}
                        </div>
                        <div class="col-lg-12">
                            <div class="browse-all-cat">
                                <a href="{{ route('job.index', ['type' => 'featured']) }}" title="">View all
                                    Featured Jobs</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    @if (!$preferedJobs->isEmpty())
        <section>
            <div class="block pt-4 pb-5">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12 mt-4">
                            <div class="heading">
                                <h2>Jobs You Might Be Interested In</h2>
                                <span>{{ $preferedJobsCount }} {{ $preferedJobsCount > 1 ? 'jobs' : 'job' }}
                                    available.</span>
                            </div><!-- Heading -->
                            {{-- List View Start --}}
                            {{-- <div class="job-listings-sec">
                                @foreach ($preferedJobs as $preferedJob)
                                    <div class="job-listing">
                                        <div class="job-title-sec">
                                            <div class="c-logo px-4"> <img src="{{ $preferedJob->employer->image_thumb_path }}" alt="" /> </div>
                                            <h3><a href="{{ route('job.show', $preferedJob->slug) }}" title="">{{ $preferedJob->title }}</a></h3>
                                            <span>{{ $preferedJob->employer->name }}</span>
                                        </div>
                                        <span class="job-lctn"><i class="la la-map-marker"></i>{{ $preferedJob->location }}</span>
                                        <span class="job-is ft">{{ $preferedJob->job_type }}</span>
                                    </div><!-- Job -->
                                @endforeach
                            </div> --}}
                            {{-- List View End --}}

                            {{-- Grid View Start --}}
                            {{-- <div class="job-grid-sec">
                                <div class="row">
                                    @foreach ($preferedJobs as $preferedJob)
                                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                            <div class="job-grid border">
                                                <div class="job-title-sec">
                                                    <div class="c-logo mt-4">
                                                        <img src="{{ $preferedJob->employer->image_thumb_path }}" alt="" style="max-height: 115px;">
                                                    </div>
                                                    <h3><a href="{{ route('job.show', $preferedJob->slug) }}" title="">{{ $preferedJob->title }}</a></h3>
                                                    <span>{{ $preferedJob->employer->name }}</span>
                                                </div>
                                                <span class="job-lctn"><i class="la la-map-marker"></i> {{ $preferedJob->location }}</span>
                                                <a class="btn-view-job" href="{{ route('job.show', $preferedJob->slug) }}" title="">View Job</a>
                                            </div><!-- JOB Grid -->
                                        </div>
                                    @endforeach
                                </div>
                            </div> --}}
                            {{-- Grid View End --}}

                            {{-- Grid View Customized Start --}}
                            <div class="job-grid-sec">
                                <div class="row">
                                    @foreach ($preferedJobs as $preferedJob)
                                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                            <div class="job-grid border slide-up-effect">
                                                <div class="row">
                                                    <div class="col-4">
                                                        <div class="c-logo mt-2 border-dotted" style="width: auto;">
                                                            <img src="{{ $preferedJob->employer->image_thumb_path }}"
                                                                alt="" style="max-height: 115px;">
                                                        </div>
                                                    </div>
                                                    <div class="col-8">
                                                        <div class="job-title-sec">
                                                            <h3 class="mt-3"><a
                                                                    href="{{ route('job.show', $preferedJob->slug) }}"
                                                                    title="">{{ $preferedJob->title }}</a></h3>
                                                            <span>{{ $preferedJob->employer->name }}</span>
                                                        </div>
                                                        <span class="job-lctn"><i class="la la-map-marker"></i>
                                                            {{ $preferedJob->location }}</span>
                                                        <a class="btn-view-job"
                                                            href="{{ route('job.show', $preferedJob->slug) }}"
                                                            title="">Apply Job</a>
                                                    </div>
                                                </div>
                                            </div><!-- JOB Grid -->
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            {{-- Grid View Customized End --}}
                        </div>
                        <div class="col-lg-12">
                            <div class="browse-all-cat">
                                <a href="{{ route('job.index', ['type' => 'interesting']) }}" title="">View all
                                    Interesting Jobs</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif


    {{-- blogs section --}}
    <section class="mb-5">
        <div class="block pt-4 pb-5">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="heading">
                            <h2>Our Latest Blogs</h2>
                        </div>
                    </div>

                    <div class="col-lg-12 mt-4">
                        <div class="blog-sec">
                            @if ($blogs->isEmpty())
                                <div class="row">
                                    <div class="col-12 mt-2 mt-md-4">
                                        <p>No Blog Posts Found.</p>
                                    </div>
                                </div>
                            @else
                                <div class="row" id="masonry">
                                    @foreach ($blogs as $blog)
                                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                            <div class="my-blog">
                                                <div class="blog-thumb">
                                                    @if (!empty($blog->image) && Storage::disk('uploads')->exists($blog->image))
                                                        <a href="{{ route('blog.show', $blog->slug) }}" title="">
                                                            <img src="{{ $blog->image_path }}"
                                                                alt="{{ $blog->name }}" />
                                                        </a>
                                                    @endif

                                                    <div class="blog-metas">
                                                        <a href="#"
                                                            title="">{{ date('F j, Y', strtotime($blog->created_at)) }}</a>
                                                        {{-- <a href="#" title="">0 Comments</a> --}}
                                                    </div>
                                                </div>
                                                <div class="blog-details">
                                                    <h3><a href="{{ route('blog.show', $blog->slug) }}"
                                                            title="{{ $blog->name }}">{{ $blog->name }}</a></h3>
                                                    {{-- {!! StringHelper::truncate($blog->content, 0, 109) !!} --}}
                                                    {!! mb_strimwidth($blog->content, 0, 120, '...') !!}
                                                    <a href="{{ route('blog.show', $blog->slug) }}" title="">Read
                                                        More <i class="la la-long-arrow-right"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <div class="mt-2 w-100">&nbsp;</div>

                        {{-- {{ $blogs->appends(request()->input())->links('vendor.pagination.theme') }} --}}
                    </div>

                </div>
            </div>
        </div>
    </section>


    {{-- <section>
        <div class="block">
            <div data-velocity="-.1" style="background: url({{ asset('frontend/images/resource/parallax2.jpg') }}) repeat scroll 50% 422.28px transparent;" class="parallax scrolly-invisible layer color light"></div><!-- PARALLAX BACKGROUND IMAGE -->
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="heading light">
                            <h2>Kind Words From Happy Candidates</h2>
                            <span>What other people thought about the service provided by JobHunt</span>
                        </div><!-- Heading -->
                        <div class="reviews-sec" id="reviews-carousel">
                            <div class="col-lg-6">
                                <div class="reviews">
                                    <img src="{{ asset('frontend/images/resource/r1.jpg') }}" alt="" />
                                    <h3>Augusta Silva <span>Web designer</span></h3>
                                    <p>Without JobHunt i’d be homeless, they found me a job and got me sorted out quickly with everything!  Can’t quite believe the service</p>
                                </div><!-- Reviews -->
                            </div>
                            <div class="col-lg-6">
                                <div class="reviews">
                                    <img src="{{ asset('frontend/images/resource/r2.jpg') }}" alt="" />
                                    <h3>Ali Tufan <span>Web designer</span></h3>
                                    <p>Without JobHunt i’d be homeless, they found me a job and got me sorted out quickly with everything!  Can’t quite believe the service</p>
                                </div><!-- Reviews -->
                            </div>
                            <div class="col-lg-6">
                                <div class="reviews">
                                    <img src="{{ asset('frontend/images/resource/r1.jpg') }}" alt="" />
                                    <h3>Augusta Silva <span>Web designer</span></h3>
                                    <p>Without JobHunt i’d be homeless, they found me a job and got me sorted out quickly with everything!  Can’t quite believe the service</p>
                                </div><!-- Reviews -->
                            </div>
                            <div class="col-lg-6">
                                <div class="reviews">
                                    <img src="{{ asset('frontend/images/resource/r2.jpg') }}" alt="" />
                                    <h3>Ali Tufan <span>Web designer</span></h3>
                                    <p>Without JobHunt i’d be homeless, they found me a job and got me sorted out quickly with everything!  Can’t quite believe the service</p>
                                </div><!-- Reviews -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>	
        </div>
    </section> --}}

    {{-- <section>
        <div class="block">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="heading">
                            <h2>Companies We've Helped</h2>
                            <span>Some of the companies we've helped recruit excellent applicants over the years.</span>
                        </div><!-- Heading -->
                        <div class="comp-sec">
                            <div class="company-img">
                                <a href="#" title=""><img src="{{ asset('frontend/images/resource/cc1.jpg') }}" alt="" /></a>
                            </div><!-- Client  -->
                            <div class="company-img">
                                <a href="#" title=""><img src="{{ asset('frontend/images/resource/cc2.jpg') }}" alt="" /></a>
                            </div><!-- Client  -->
                            <div class="company-img">
                                <a href="#" title=""><img src="{{ asset('frontend/images/resource/cc3.jpg') }}" alt="" /></a>
                            </div><!-- Client  -->
                            <div class="company-img">
                                <a href="#" title=""><img src="{{ asset('frontend/images/resource/cc4.jpg') }}" alt="" /></a>
                            </div><!-- Client  -->
                            <div class="company-img">
                                <a href="#" title=""><img src="{{ asset('frontend/images/resource/cc5.jpg') }}" alt="" /></a>
                            </div><!-- Client  -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> --}}

    {{-- <section>
        <div class="block">
            <div data-velocity="-.1" style="background: url({{ asset('frontend/images/resource/parallax3.jpg') }}) repeat scroll 50% 422.28px transparent;" class="parallax scrolly-invisible no-parallax"></div><!-- PARALLAX BACKGROUND IMAGE -->
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="heading">
                            <h2>Quick Career Tips</h2>
                            <span>Found by employers communicate directly with hiring managers and recruiters.</span>
                        </div><!-- Heading -->
                        <div class="blog-sec">
                            <div class="row">
                                <div class="col-lg-4">
                                    <div class="my-blog">
                                        <div class="blog-thumb">
                                            <a href="#" title=""><img src="{{ asset('frontend/images/resource/b1.jpg') }}" alt="" /></a>
                                            <div class="blog-metas">
                                                <a href="#" title="">March 29, 2017</a>
                                                <a href="#" title="">0 Comments</a>
                                            </div>
                                        </div>
                                        <div class="blog-details">
                                            <h3><a href="#" title="">Attract More Attention Sales And Profits</a></h3>
                                            <p>A job is a regular activity performed in exchange becoming an employee, volunteering, </p>
                                            <a href="#" title="">Read More <i class="la la-long-arrow-right"></i></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="my-blog">
                                        <div class="blog-thumb">
                                            <a href="#" title=""><img src="{{ asset('frontend/images/resource/b2.jpg') }}" alt="" /></a>
                                            <div class="blog-metas">
                                                <a href="#" title="">March 29, 2017</a>
                                                <a href="#" title="">0 Comments</a>
                                            </div>
                                        </div>
                                        <div class="blog-details">
                                            <h3><a href="#" title="">11 Tips to Help You Get New Clients</a></h3>
                                            <p>A job is a regular activity performed in exchange becoming an employee, volunteering, </p>
                                            <a href="#" title="">Read More <i class="la la-long-arrow-right"></i></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="my-blog">
                                        <div class="blog-thumb">
                                            <a href="#" title=""><img src="{{ asset('frontend/images/resource/b3.jpg') }}" alt="" /></a>
                                            <div class="blog-metas">
                                                <a href="#" title="">March 29, 2017</a>
                                                <a href="#" title="">0 Comments</a>
                                            </div>
                                        </div>
                                        <div class="blog-details">
                                            <h3><a href="#" title="">An Overworked Newspaper Editor</a></h3>
                                            <p>A job is a regular activity performed in exchange becoming an employee, volunteering, </p>
                                            <a href="#" title="">Read More <i class="la la-long-arrow-right"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> --}}

    {{-- <section>
        <div class="block no-padding">
            <div class="container fluid">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="simple-text">
                            <h3>Gat a question?</h3>
                            <span>We're here to help. Check out our FAQs, send us an email or call us at 1 (800) 555-5555</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> --}}

    {{-- newsletter section --}}
    {{-- <section class="" style="padding-top: 70px;">
    <div class="subscribe-area">
        <div class="section-title">
            <h2>Subscribe Newsletter</h2>
        </div>
        
        <div class="subscribe-item">
            <form action="{{ route('newsletter.store') }}" method="post" class="newsletter-form" data-toggle="validator" novalidate="true">
                @csrf

                <input type="email" class="form-control" placeholder="Enter Your Email" name="email" autocomplete="off" required>
                <button class="btn subscribe-btn disabled" type="submit" style="pointer-events: all; cursor: pointer;">
                    Subscribe
                </button>
                <div id="validator-newsletter" class="form-result"></div>
            </form>
        </div>
    </div>
</section> --}}
    {{-- newsletter section --}}


    <!-- Modal -->
    <div class="modal fade" id="homepage-social-modal" tabindex="-1" role="dialog"
        aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-md" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLongTitle">Follow Us On</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="widget">
                        <div class="about_widget">
                            <div class="row social-modal pb-4">
                                @if (!empty($setting->social_facebook))
                                    <div class="col-3">
                                        <a href="{{ $setting->social_facebook }}" title="facebook" target="_blank"><i
                                                class="la la-facebook-square"></i></a>
                                    </div>
                                @endif
                                @if (!empty($setting->social_twitter))
                                    <div class="col-3">
                                        <a href="{{ $setting->social_twitter }}" title="twitter" target="_blank"><i
                                                class="la la-twitter"></i></a>
                                    </div>
                                @endif
                                @if (!empty($setting->social_instagram))
                                    <div class="col-3">
                                        <a href="{{ $setting->social_instagram }}" title="instagram" target="_blank"><i
                                                class="la la-instagram"></i></a>
                                    </div>
                                @endif
                                @if (!empty($setting->social_linkedin))
                                    <div class="col-3">
                                        <a href="{{ $setting->social_linkedin }}" title="linkedin" target="_blank"><i
                                                class="la la-linkedin"></i></a>
                                    </div>
                                @endif
                            </div>
                        </div><!-- About Widget -->
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('styles')
    <style>
        body.modal-open {
            padding-right: 0px !important;
        }

        #homepage-social-modal .social a:hover {
            color: #8a99b3;
        }
    </style>
@endsection

@section('scripts')
    <script>
        var facebookLink = '{{ $setting->social_facebook }}';
        var twitterLink = '{{ $setting->social_twitter }}';
        var instagramLink = '{{ $setting->social_instagram }}';
        var linkedinLink = '{{ $setting->social_linkedin }}';

        $(window).on('load', function() {
            if (facebookLink || twitterLink || instagramLink || linkedinLink) {
                if (getCookie('popupClosed') != 'true')
                    $('#homepage-social-modal').modal('show');
            }
        }).on('hidden.bs.modal', function(e) {
            setCookie('popupClosed', 'true', 1);
        });

        function getCookie(cname) {
            
            let name = cname + "=";

            let ca = document.cookie.split(';');
            for (let i = 0; i < ca.length; i++) {
                let c = ca[i];
                while (c.charAt(0) == ' ') {
                    c = c.substring(1);
                }
                if (c.indexOf(name) == 0) {
                    return c.substring(name.length, c.length);
                }
            }
            return "";
        }

        function setCookie(cname, cvalue, exdays) {
            const d = new Date();
            d.setTime(d.getTime() + (exdays * 24 * 60 * 60 * 1000));
            let expires = "expires=" + d.toUTCString();
            document.cookie = cname + "=" + cvalue + ";" + expires + ";path=/";
        }

        $(document).ready(function() {
            $('#companies-carousel-custom').slick({
                slidesToShow: 8,
                slidesToScroll: 1,
                arrows: true,
                autoplay: true,
                slide: 'div',
                fade: false,
                infinite: true,
                dots: false,
                responsive: [{
                        breakpoint: 980,
                        settings: {
                            slidesToShow: 3,
                            slidesToScroll: 1,
                            infinite: true,
                            vertical: false,
                            centerMode: false,
                            centerPadding: '0px',
                            dots: false,
                            arrows: false
                        }
                    },
                    {
                        breakpoint: 767,
                        settings: {
                            slidesToShow: 2,
                            slidesToScroll: 1,
                            infinite: true,
                            vertical: false,
                            centerMode: false,
                            centerPadding: '0px',
                            dots: false,
                            arrows: false
                        }
                    },
                    {
                        breakpoint: 520,
                        settings: {
                            slidesToShow: 1,
                            slidesToScroll: 1,
                            infinite: true,
                            vertical: false,
                            centerMode: false,
                            centerPadding: '0px',
                            dots: false,
                            arrows: false
                        }
                    }
                ]
            });
        });
    </script>
@endsection

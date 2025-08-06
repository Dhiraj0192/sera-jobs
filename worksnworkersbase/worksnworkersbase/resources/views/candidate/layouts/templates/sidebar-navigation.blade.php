<ul class="candidate-sidebar-menu">
    <li class="{{ (request()->is('candidate/dashboard')) ? 'active' : '' }}">
        <a href="{{ route('candidate.dashboard') }}" title=""><i class="la la-tachometer"></i>Dashboard</a>
    </li>
    <li class="{{ ( request()->is('candidate/profile*') || request()->is('candidate/cv*') || request()->is('candidate/prefered-job-categories*') || request()->is('candidate/education*') || request()->is('candidate/work-experience*') || request()->is('candidate/skill*') || request()->is('candidate/training*') ) ? 'active' : '' }}">
        <a href="{{ route('candidate.profile.index') }}" title=""><i class="la la-file-text"></i>My Profile</a>
    </li>
    {{-- <li><a href="candidates_my_resume.html" title=""><i class="la la-briefcase"></i>My Resume</a></li> --}}
    <li class="{{ ( request()->is('candidate/shortlist*') ) ? 'active' : '' }}">
        <a href="{{ route('candidate.shortlist.index') }}" title=""><i class="la la-heart-o"></i>Wishlists</a>
    </li>
    <li class="{{ ( request()->is('candidate/applied-jobs') ) ? 'active' : '' }}">
        <a href="{{ route('candidate.job.applied-jobs') }}" title=""><i class="la la-paper-plane"></i>Applied Jobs</a>
    </li>
    {{-- <li><a href="candidates_job_alert.html" title=""><i class="la la-user"></i>Job Alerts</a></li> --}}
    {{-- <li><a href="candidates_cv_cover_letter.html" title=""><i class="la la-file-text"></i>Cv & Cover Letter</a></li> --}}
    <li><a href="javascript:void(0)" class="btn-logout" title=""><i class="la la-lock"></i>Logout</a></li>
</ul>
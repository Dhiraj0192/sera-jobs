<ul class="employer-sidebar-menu">
    <li class="{{ (request()->is('employer/dashboard')) ? 'active' : '' }}">
        <a href="{{ route('employer.dashboard') }}" title=""><i class="la la-tachometer"></i>Dashboard</a>
    </li>
    <li class="{{ ( request()->is('employer/profile*') ) ? 'active' : '' }}">
        <a href="{{ route('employer.profile.index') }}" title=""><i class="la la-file-text"></i>Company Profile</a>
    </li>
    <li class="{{ ( request()->is('employer/jobs*') ) ? 'active' : '' }}">
        <a href="{{ route('employer.jobs.index') }}" title=""><i class="la la-briefcase"></i>Manage Jobs</a>
    </li>
    {{-- <li>
        <a href="employer_resume.html" title=""><i class="la la-paper-plane"></i>Resumes</a>
    </li> --}}
    {{-- <li>
        <a href="employer_transactions.html" title=""><i class="la la-money"></i>Transactions</a>
    </li>
    <li>
        <a href="employer_packages.html" title=""><i class="la la-user"></i>Packages</a>
    </li>
    <li>
        <a href="{{ route('employer.jobs.create') }}" title=""><i class="la la-file-text"></i>Post a New Job</a>
    </li>
    <li>
        <a href="employer_job_alert.html" title=""><i class="la la-flash"></i>Job Alerts</a>
    </li> --}}
    @if(Auth::user()->isImpersonating())
        <li>
            <a href="{{ action('UserController@stopImpersonate') }}"><i class="la la-stop"></i> Stop Access</a>
        </li>
    @else
        <li><a href="javascript:void(0)" class="btn-logout" title=""><i class="la la-unlink"></i>Logout</a></li>
    @endif
</ul>
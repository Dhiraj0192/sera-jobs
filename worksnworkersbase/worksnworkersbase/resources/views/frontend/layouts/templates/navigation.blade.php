<ul>
    <li class="{{-- menu-item-has-children --}}">
        <a href="{{ route('homepage') }}" title="">Home</a>
    </li>
    
    {{-- @if (PageHelper::getPageBySlug('about-us'))
        <li>
            <a href="{{ url('about-us') }}">About Us</a>
        </li>
    @endif --}}

    <li>
        <a href="{{ route('job.index', ['job_type' => 'Internship']) }}">Internship</a>
    </li>

    @if (PageHelper::getPageBySlug('blogs'))
        <li>
            <a href="{{ url('blogs') }}">Blogs</a>
        </li>
    @endif

    @if (0)
        <li class="{{-- menu-item-has-children --}}">
            <a href="#" title="">Employers</a>
            {{-- <ul>
                <li><a href="employer_list1.html" title=""> Employer List 1</a></li>
                <li><a href="employer_list2.html" title="">Employer List 2</a></li>
                <li><a href="employer_list3.html" title="">Employer List 3</a></li>
                <li><a href="employer_list4.html" title="">Employer List 4</a></li>
                <li><a href="employer_single1.html" title="">Employer Single 1</a></li>
                <li><a href="employer_single2.html" title="">Employer Single 2</a></li>
                <li class="menu-item-has-children">
                    <a href="#" title="">Employer Dashboard</a>
                    <ul>
                        <li><a href="employer_manage_jobs.html" title="">Employer Job Manager</a></li>
                        <li><a href="employer_packages.html" title="">Employer Packages</a></li>
                        <li><a href="employer_post_new.html" title="">Employer Post New</a></li>
                        <li><a href="employer_profile.html" title="">Employer Profile</a></li>
                        <li><a href="employer_resume.html" title="">Employer Resume</a></li>
                        <li><a href="employer_transactions.html" title="">Employer Transaction</a></li>
                        <li><a href="employer_job_alert.html" title="">Employer Job Alert</a></li>
                        <li><a href="employer_change_password.html" title="">Employer Change Password</a></li>
                    </ul>
                </li>
            </ul> --}}
        </li>
        <li class="{{-- menu-item-has-children --}}">
            <a href="#" title="">Candidates</a>
            {{-- <ul>
                <li><a href="candidates_list.html" title="">Candidates List 1</a></li>
                <li><a href="candidates_list2.html" title="">Candidates List 2</a></li>
                <li><a href="candidates_list3.html" title="">Candidates List 3</a></li>
                <li><a href="candidates_single.html" title="">Candidates Single 1</a></li>
                <li><a href="candidates_single2.html" title="">Candidates Single 2</a></li>
                <li class="menu-item-has-children">
                    <a href="#" title="">Candidates Dashboard</a>
                    <ul>
                        <li><a href="candidates_my_resume.html" title="">Candidates Resume</a></li>
                        <li><a href="candidates_my_resume_add_new.html" title="">Candidates Resume new</a></li>
                        <li><a href="candidates_profile.html" title="">Candidates Profile</a></li>
                        <li><a href="candidates_shortlist.html" title="">Candidates Shortlist</a></li>
                        <li><a href="candidates_job_alert.html" title="">Candidates Job Alert</a></li>
                        <li><a href="candidates_dashboard.html" title="">Candidates Dashboard</a></li>
                        <li><a href="candidates_cv_cover_letter.html" title="">CV Cover Letter</a></li>
                        <li><a href="candidates_change_password.html" title="">Change Password</a></li>
                        <li><a href="candidates_applied_jobs.html" title="">Candidates Applied Jobs</a></li>
                    </ul>
                </li>
            </ul> --}}
        </li>
    @endif
    
    <li class="{{-- menu-item-has-children --}}">
        <a href="{{ route('job.index') }}" title="">Jobs</a>
        {{-- <ul>
            <li><a href="job_list_classic.html">Job List Classic</a></li>
            <li><a href="job_list_grid.html">Job List Grid</a></li>
            <li><a href="job_list_modern.html">Job List Modern</a></li>
            <li><a href="job_single1.html">Job Single 1</a></li>
            <li><a href="job_single2.html">Job Single 2</a></li>
            <li><a href="job-single3.html">Job Single 3</a></li>
        </ul> --}}
    </li>
    @if (PageHelper::getPageBySlug('contact-us'))
        <li>
            <a href="{{ route('page.contact') }}">Contact Us</a>
        </li>    
    @endif
    @guest
        {{-- <li><a href="{{ route('upload-cv') }}" class="pr-0"><i class="la la-upload"></i> Upload CV</a></li> --}}
    @endguest
</ul>

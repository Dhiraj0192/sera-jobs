<?php

namespace App\Http\Controllers;

// use App\Http\Controllers\Controller;

use App\Http\Requests\ContactFormRequest;
use App\Mail\ContactSubmission;
use App\Models\Blog;
use App\Models\Category;
use App\Models\Job;
use App\Models\PreferedJobCategory;
use App\Models\JobApplication;
use App\Models\Role;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Helpers\RecordHelper;
class SiteController extends Controller
{
    protected $pageSize = 12;

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        
        $setting = Setting::first();

        $popularCategories = Category::where('type', 'job')
            ->withCount('active_jobs')
            ->orderBy('active_jobs_count', 'DESC')
            ->limit(8)
            ->get();

        $activeJobsCount = Job::where([
            ['status', '=', 1],
            ['deadline', '>=', date('Y-m-d')],
            ])->count();

        $featuredJobs = Job::where([
                ['status', '=', 1],
                ['featured', '=', 1],
                ['deadline', '>=', date('Y-m-d')],
            ])->orderBy('created_at', 'DESC')->limit(9)->get();

        // Premium Jobs
        $premiumJobs = Job::where([
                ['status', '=', 1],
                ['premium', '=', 1],
                ['deadline', '>=', date('Y-m-d')],
            ])->orderBy('created_at', 'DESC')->limit(9)->get();
        
        // Internship Jobs
        $internshipJobs = Job::where([
                ['status', '=', 1],
                ['job_type', '=', 'Internship'],
                ['deadline', '>=', date('Y-m-d')],
            ])->orderBy('created_at', 'DESC')->limit(9)->get();

        $employerRole = Role::where('slug', 'employer')->first();

        // Recent Jobs
        $recentJobs = Job::where([
                ['status', '=', 1],
                ['deadline', '>=', date('Y-m-d')],
                ['created_at', '>=', date("Y-m-d H:i:s", strtotime("-12 month"))],
            ])
            ->orderBy('created_at', 'DESC')
            ->limit(10)
            ->get();

        // Recent Jobs of Employers
        $recentEmployersJobs = User::where('role_id', $employerRole->id)
            ->whereNotNull('email_verified_at')
            ->has('recent_active_jobs', '>' , 0)
            ->with(['recent_active_jobs' => function ($q){
                $q->orderBy('created_at', 'DESC');
                $q->limit(9);
            }])
            ->withCount('recent_active_jobs')
            ->orderBy('recent_active_jobs_count', 'DESC')
            ->limit(10)
            ->get();

        // Recent Jobs of Categories
        $recentCategoriesJobs = Category::where('type', 'job')
            ->has('recent_active_jobs', '>' , 0)
            ->with(['recent_active_jobs' => function ($q){
                $q->orderBy('created_at', 'DESC');
                $q->limit(9);
            }])
            ->withCount('recent_active_jobs')
            ->orderBy('recent_active_jobs_count', 'DESC')
            ->limit(10)
            ->get();

        // Jobs of Prefered Categories
        $candidateId = null;
        if(Auth::check() && Auth::user()->isCandidate()){
            $candidateId = Auth::user()->id;
        }

        $preferedJobCategories = PreferedJobCategory::select('category_id')->where('candidate_id', $candidateId)->get();

        $preferedJobs = Job::where([
                ['status', '=', 1],
                ['deadline', '>=', date('Y-m-d')],
            ])
            ->whereIn('category_id', $preferedJobCategories)
            ->orderBy('created_at', 'DESC')->limit(6)->get();

        $preferedJobsCount = $preferedJobs->count();
        

        $blogs = Blog::where('status', 'active')->latest()->take(3)->get();
        $cv_total = RecordHelper::getTotalCVSubmitted();
        $total_comp = RecordHelper::getTotalCompanies();
        $total_views = RecordHelper::getTotalViews();
        $interviewedJobApplicationCount = JobApplication::where('status', 3)->count();
        $acceptedJobApplicationCount = JobApplication::where('status', 1)->count();

        return view('frontend.site.index', compact('setting', 'popularCategories', 'featuredJobs', 'premiumJobs', 'recentJobs', 'internshipJobs', 'activeJobsCount', 'preferedJobs', 'preferedJobsCount', 'recentCategoriesJobs', 'recentEmployersJobs','blogs','cv_total','total_comp','total_views','interviewedJobApplicationCount','acceptedJobApplicationCount'));
    }

    public function contact()
    {
        $setting = Setting::where('id', 1)->first();

        return view('frontend.site.contact', compact('setting'));
    }

    public function contactSubmission(ContactFormRequest $request)
    {
        $setting = Setting::where('id', 1)->first();

        if(!empty($setting->default_email_address))
            $to[] = $setting->default_email_address;
        if(!empty($setting->email) && $setting->email != $setting->default_email_address)
            $to[] = $setting->email;

        $admins = User::where('role_id', 1)->get();
        if(!$admins->isEmpty()){
            foreach($admins as $admin){
                $to[] = $admin->email;
            }
        }

        Mail::to($to)->send(new ContactSubmission($setting, $request));
        
        return redirect()->back()->with('flash_success', 'Thank you for your enquiry. We will get back to you shortly.');
    }

    public function blogs(){
        $blogs = Blog::where('status', 'active')->orderBy('created_at', 'DESC')->paginate($this->pageSize);

        return view('frontend.site.blogs', compact('blogs'));
    }

    public function showBlog($slug)
    {
        $blog = Blog::where('slug', '=', $slug)->firstOrFail();
        $recentBlogs = Blog::where('status', '=', 'active')->where('id', '!=', $blog->id)->orderBy('created_at', 'DESC')->limit(10)->get();
        $previousBlog = Blog::where('status', '=', 'active')->where('id', '<', $blog->id)->orderBy('id', 'DESC')->first();
        $nextBlog = Blog::where('status', '=', 'active')->where('id', '>', $blog->id)->orderBy('id', 'ASC')->first();
        return view('frontend.site.showBlog', compact('blog', 'recentBlogs', 'previousBlog', 'nextBlog'));
    }
    
}

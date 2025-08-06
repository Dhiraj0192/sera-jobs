<?php

namespace App\Http\Controllers;

use App\Helpers\MediaHelper;
use App\Helpers\OptionHelper;
use App\Http\Requests\JobApplicationRequest;
use App\Models\Category;
use App\Models\Job;
use App\Models\JobApplication;
use App\Models\Setting;
use App\Models\Shortlist;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\JobApplicationSubmission;
use App\Models\PreferedJobCategory;

class JobController extends Controller
{
    protected $page_size = 30;

    public function index(Request $request)
    {
        $categories = Category::where('type', 'job')->orderBy('name')->get();

        $jobs = $this->dataProvider($request);

        $filterOptions = $this->getFilterOptions();

        return view('frontend.job.index', compact('jobs', 'filterOptions', 'categories'));
    }

    protected function dataProvider($request)
    {
        $jobs = DB::table('jobs')->select('*')->where('status', 1)->where('deadline', '>=', date('Y-m-d'));
        // 
        if ( ($request->has('search') && !empty($request->search) && ($request->category == NULL) ) ) {
            $jobs = $jobs->where('title', 'LIKE', "%$request->search%");

            $jobs = $jobs->groupBy('jobs.id');

            $jobs = $jobs->paginate($this->page_size);

            return $jobs;

        }

        if ( ($request->has('search') && !empty($request->search) && ($request->has('category'))) ) {
            $jobs = $jobs->where('title', 'LIKE', "%$request->search%")->where('category_id', $request->category);
        }

        if ( ($request->has('type') && !empty($request->type)) ) {
            if($request->type == 'featured')
                $jobs = $jobs->where('featured', 1);

            if($request->type == 'interesting'){
                $candidateId = null;
                if(Auth::check() && Auth::user()->isCandidate()){
                    $candidateId = Auth::user()->id;
                }

                $preferedJobCategories = PreferedJobCategory::select('category_id')->where('candidate_id', $candidateId)->get();

                $jobs = $jobs->whereIn('category_id', $preferedJobCategories);
            }

            if($request->type == 'recent')
                $jobs = $jobs->where('created_at', '>=', date("Y-m-d H:i:s", strtotime("-1 month")));
            
            if($request->type == 'premium')
                $jobs = $jobs->where('premium', 1);
        }

        if ( ($request->has('category') && !empty($request->category)) ) {
            $jobs = $jobs->whereIn('category_id', explode(',', $request->category));
        }

        if ( ($request->has('job_type') && !empty($request->job_type)) ) {
            $jobs = $jobs->whereIn('job_type', explode(',', $request->job_type));
        }

        if ( ($request->has('job_level') && !empty($request->job_level)) ) {
            $jobs = $jobs->whereIn('job_level', explode(',', $request->job_level));
        }

        if ( ($request->has('qualification') && !empty($request->qualification)) ) {
            $jobs = $jobs->whereIn('qualification', explode(',', $request->qualification));
        }

        if ( ($request->has('experience') && !empty($request->experience)) ) {
            $jobs = $jobs->where(function ($query) use($request) {
                foreach(explode(',', $request->experience) as $experience){
                    switch ($experience) {
                        case 'Less than 1 Year':
                            $query->orWhereBetween('experience', [0, 12]);
                        break;
                        case '1 to 2 Years':
                            $query->orWhereBetween('experience', [12, 24]);
                        break;
                        case '2 to 4 Years':
                            $query->orWhereBetween('experience', [24, 48]);
                        break;
                        default:
                            # Above 4 Years
                            $query->orWhereBetween('experience', [48, 1000]);
                        break;
                    }
                }
            });
        }

        if ( ($request->has('salary') && !empty($request->salary)) ) {
            $jobs = $jobs->where(function ($query) use($request) {
                foreach(explode(',', $request->salary) as $salary){
                    switch ($salary) {
                        case 'Negotiable':
                            $query->orWhere(function ($query) {
                                $query->where('salary_negotiable', '=', 1);
                            });
                        break;
                        case 'Upto 20k':
                            $query->orWhere(function ($query) {
                                $query->where('min_salary', '>=', 0)
                                    ->Where('max_salary', '<=', 20000);
                            });
                        break;
                        case '20k to 50k':
                            $query->orWhere(function ($query) {
                                $query->where('min_salary', '>=', 20000)
                                    ->Where('max_salary', '<=', 50000);
                            });
                        break;
                        default:
                            # Above 50k
                            $query->orWhere(function ($query) {
                                $query->where('min_salary', '>=', 50000)
                                    ->Where('max_salary', '<=', 99999999);
                            });
                        break;
                    }
                }
            });
        }

        $jobs = $jobs->groupBy('jobs.id');

        $jobs = $jobs->paginate($this->page_size);
        
        return $jobs;
    }

    protected function getFilterOptions()
    {
        $filterOptions['job_types'] = OptionHelper::getJobTypes();
        $filterOptions['experiences'] = OptionHelper::getExperience();
        $filterOptions['job_levels'] = OptionHelper::getJobLevels();
        $filterOptions['qualifications'] = OptionHelper::getQualifications();
        $filterOptions['salary_ranges'] = OptionHelper::getSalaryRanges();

        return $filterOptions;
    }

    public function show($slug){
        $job = Job::where([
            ['slug', '=', $slug],
            ['status', '=', 1],
        ])->firstOrFail();

        $job->views++;

        $job->save();

        $job->refresh();

        $addedToShortlist = false;
        $appliedToJob = false;
        $cvUploaded = false;

        if(Auth::check() && Auth::user()->isCandidate()){
            $candidate = Auth::user();

            if(!empty($candidate->cv))
                $cvUploaded = true;

            $shortListed = Shortlist::where('candidate_id', $candidate->id)->where('job_id', $job->id)->first();
            if($shortListed)
                $addedToShortlist = true;

            $appliedToJob = JobApplication::where('job_id', $job->id)->where('candidate_id', $candidate->id)->first();
        }

        $totalApplication = JobApplication::where('job_id', $job->id)->count();

        /* $recentJobs = Job::whereNotIn('id', [$job->id])
            ->where([
                ['status', '=', 1],
                ['deadline', '>=', date('Y-m-d')],
            ])
            ->limit(4)
            ->get(); */

        // Recent Jobs of Categories
        $similarJobs = Job::where('status', 1)
            ->where('category_id', $job->category_id)
            ->where('deadline', '>=', date('Y-m-d'))
            ->where('id', '!=', $job->id)
            ->limit(5)
            ->get();

        // Categories with job count
        $categoriesWithCounts = Category::where('type', 'job')
            ->withCount('active_jobs')
            ->orderBy('name', 'ASC')
            ->get();

        return view('frontend.job.show', compact('job', /* 'recentJobs', */ 'similarJobs', 'addedToShortlist', 'appliedToJob', 'cvUploaded', 'totalApplication', 'categoriesWithCounts'));
    }

    public function apply(JobApplicationRequest $request, $id){
        $job = Job::findOrFail($id);
        $data = $request->except('cover_letter_file');

        $data['job_id'] = $job->id;
        $data['candidate_id'] = Auth::user()->id;

        if($request->hasFile('cover_letter_file'))
        {
            $filelocation = MediaHelper::upload($request->file('cover_letter_file'), 'user/cover_letter', false, false);
            $file_path = $filelocation['storage'];
            
            $data['cover_letter_file'] = $file_path;
        }

        $jobApplication = JobApplication::create($data);

        if($jobApplication){
            $setting = Setting::where('id', 1)->first();

            if(!empty($setting->default_email_address))
                $bcc[] = $setting->default_email_address;
            if(!empty($setting->email) && $setting->email != $setting->default_email_address)
                $bcc[] = $setting->email;

            $admins = User::where('role_id', 1)->get();
            if(!$admins->isEmpty()){
                foreach($admins as $admin){
                    $bcc[] = $admin->email;
                }
            }

            $to[] = $job->employer->email;

            Mail::to($to)->bcc($bcc)->send(new JobApplicationSubmission($setting, Auth::user(), $job->employer, $job, $jobApplication));

            return redirect()->route('job.show', $job->slug)->with('flash_success', 'Job application submitted successfully.');
        }

        return back()->with('flash_error', 'Job application could not be submitted.');
    }

    public function toggleShortlist(Request $request, $id){
        if (!$request->ajax()) {
            abort(403, trans('auth.unauthorized'));
        }
        $response = [
            'status' => 'error',
            'message' => trans('general.wishlist-error', ['title' => 'Job'])
        ];

        $model = Job::find($id);

        $shortlist = Shortlist::where([
            'candidate_id' => Auth::user()->id,
            'job_id' => $model->id])->first();
        if($shortlist){
            if($shortlist->delete())
                $response = [
                    'status' => 'success',
                    'action' => 'delete',
                    'message' => trans('general.shortlist-remove', ['title' => 'Job'])
                ];
        }else{
            $shortlist = new Shortlist();
            $shortlist->job_id = $model->id;
            $shortlist->candidate_id = Auth::user()->id;
            if($shortlist->save())
                $response = [
                    'status' => 'success',
                    'action' => 'add',
                    'message' => trans('general.shortlist-add', ['title' => 'Job'])
                ];
        }

        return response()->json($response);
    }

}

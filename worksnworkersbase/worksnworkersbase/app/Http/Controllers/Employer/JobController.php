<?php

namespace App\Http\Controllers\Employer;

use App\Helpers\MediaHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Employer\JobRequest;
use App\Models\Category;
use App\Models\Job;
use App\Models\JobApplication;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\JobApplicationStatus;
use Illuminate\Support\Facades\Storage;

class JobController extends Controller
{
    protected $page_size = 10;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $jobs = Job::where('employer_id', Auth::user()->id)->orderBy('created_at', 'DESC')->paginate($this->page_size);

        $postedJobCount = Auth::user()->jobs->count();

        $activeJobCount = Auth::user()->active_jobs->count();

        $jobIds = $jobs->map(function ($job) {
            return $job->id;
        });

        $totalApplicationCount = JobApplication::whereIn('job_id', $jobIds)->count();

        return view('employer.jobs.index', compact('jobs', 'postedJobCount', 'activeJobCount', 'totalApplicationCount'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $categories = Category::where('parent_id', 0)->where('type', 'job')->get();

        return view('employer.jobs.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(JobRequest $request)
    {
        $data = $request->all();

        $model = new Job();
        $model->fill($data);

        if($model->save()){
            return redirect()->route('employer.jobs.index')->with('flash_success', 'Job created successfully');
        }

        return back()->with('flash_error', 'Job could not be created.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Job $job)
    {
        $job->abortIfNotOwner();

        return view('employer.jobs.show', compact('job'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Job $job)
    {
        $job->abortIfNotOwner();

        $categories = Category::where('parent_id', 0)->where('type', 'job')->get();

        return view('employer.jobs.edit', compact('job', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(JobRequest $request, Job $job)
    {
        $job->abortIfNotOwner();

        $data = $request->all();
        
        $job->fill($data);

        if($job->save()){
            /**
             * If job is closed, decline processing and interviewed application
             * and send them email telling them their application was declined
             */
            if($job->status == 2)
                $this->sendEmailClosedJob($job);

            return redirect()->route('employer.jobs.index')->with('flash_success', 'Job updated successfully.');
        }

        return back()->with('flash_error', 'Job could not be updated.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Job $job)
    {
        $job->abortIfNotOwner();

        $applicationsWithFile = $job->applicationsWithCoverLetterFile;

        foreach($applicationsWithFile as $application){
            if(!empty($application->cover_letter_file) && Storage::disk('uploads')->exists($application->cover_letter_file)){
                MediaHelper::destroy($application->cover_letter_file);
            }
        }

        if($job->delete()){
            return redirect()->route('employer.jobs.index')->with('flash_success', 'Job deleted successfully.');
        }

        return back()->with('flash_error', 'Job could not be deleted.');
    }

    public function close(Job $job)
    {
        $job->abortIfNotOwner();

        $job->status = 2;

        if($job->save()){
            $this->sendEmailClosedJob($job);

            return redirect()->route('employer.jobs.index')->with('flash_success', 'Job closed successfully.');
        }

        return back()->with('flash_error', 'Job could not be closed.');
    }

    /**
     * Declines all processing and interviewed applications and
     * sends the candidates email telling them their application
     * has been declined 
     */
    public function sendEmailClosedJob(Job $job){
        $job->abortIfNotOwner();

        $setting = Setting::where('id', 1)->first();

        // Decline Processing Applications
        $processingApplications = $job->processingApplications;

        $declineProcessingApplications = $job->processingApplications()->update([
            'status' => '0'
        ]);

        // Decline Interviewed Applications
        $interviewedApplications = $job->interviewedApplications;

        $declineInterviewedApplications = $job->interviewedApplications()->update([
            'status' => '0'
        ]);

        $jobApplications = $processingApplications->merge($interviewedApplications);

        /**
         * Send email to candidates of Processing and Interviewed Application
         * telling them their application was declined
         */
        if(!$jobApplications->isEmpty()){
            foreach($jobApplications as $jobApplication){
                $jobApplication->refresh();

                $candidate = $jobApplication->candidate;

                $to[] = $candidate->email;

                Mail::to($to)->send(new JobApplicationStatus($setting, $candidate, $job, $jobApplication));
            }
        }

        return true;
    }

    public function applications(Job $job){
        $job->abortIfNotOwner();

        $applicants = JobApplication::where('job_id', $job->id)->orderBy('created_at', 'DESC')->get();

        return view('employer.jobs.applications', compact('job', 'applicants'));
    }

    public function application(JobApplication $jobApplication){
        $job = $jobApplication->job;
        
        $job->abortIfNotOwner();

        $candidate = $jobApplication->candidate;

        return view('employer.jobs.job-application', compact('job', 'candidate', 'jobApplication'));
    }

    public function updateApplication(Request $request, JobApplication $jobApplication){
        $job = $jobApplication->job;
        
        $job->abortIfNotOwner();

        $validated = $request->validate([
            'status' => 'required|digits_between:0,3',
        ]);

        $jobApplication->status = $validated['status'];

        if($jobApplication->save()){
            $candidate = $jobApplication->candidate;

            $setting = Setting::where('id', 1)->first();

            $to[] = $candidate->email;

            Mail::to($to)->send(new JobApplicationStatus($setting, $candidate, $job, $jobApplication));

            return redirect()->route('employer.jobs.job-application', $jobApplication->id)->with('flash_success', 'Job Application status updated successfully.');
        }

        return back()->with('flash_error', 'Job Application status could not be updated.');
    }
    
}

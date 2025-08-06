<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Job;
use App\Models\JobApplication;
use Illuminate\Http\Request;

class JobApplicationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Job $job)
    {
        $job_applications = JobApplication::where('job_id', $job->id)->get();

        return view('admin.job-applications.index', compact('job', 'job_applications'));
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(JobApplication $job_application)
    {
        $job = $job_application->job;
        $candidate = $job_application->candidate;

        return view('admin.job-applications.show', compact('job_application', 'job', 'candidate'));
    }

}

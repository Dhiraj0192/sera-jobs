<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Models\JobApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JobController extends Controller
{
    protected $page_size = 10;

    public function appliedJobs(){
        $appliedJobs = JobApplication::where('candidate_id', Auth::user()->id)->paginate($this->page_size);

        return view('candidate.job.applied-jobs', compact('appliedJobs'));
    }
}

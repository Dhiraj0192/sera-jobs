<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Models\JobApplication;
use App\Models\Shortlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('candidate');
    }

    public function index(){
        $appliedJobsCount = JobApplication::where('candidate_id', Auth::user()->id)->get()->count();

        $shortListedJobsCount = Shortlist::where('candidate_id', Auth::user()->id)->get()->count();

        return view('candidate.dashboard.index', compact('appliedJobsCount', 'shortListedJobsCount'));
    }
}

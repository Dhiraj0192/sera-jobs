<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Job;
use App\Models\JobApplication;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
	public function index()
	{
		$roleEmployer = Role::where('slug', 'employer')->first();
		$roleCandidate = Role::where('slug', 'candidate')->first();

		$employerCount = User::where('role_id', $roleEmployer->id)->count();
		$candidateCount = User::where('role_id', $roleCandidate->id)->count();

		$JobCount = Job::count();
		$activeJobCount = Job::where([
			['status', '=', 1],
			['deadline', '>=', date('Y-m-d')],
		])->count();

		$vacancyCount = Job::where([
			['status', '=', 1],
			['deadline', '>=', date('Y-m-d')],
		])->sum('vacant_post');

		$jobApplicationCount = JobApplication::count();
		$processingJobApplicationCount = JobApplication::where('status', 2)->count();
		$interviewedJobApplicationCount = JobApplication::where('status', 3)->count();
		$acceptedJobApplicationCount = JobApplication::where('status', 1)->count();
		$declinedJobApplicationCount = JobApplication::where('status', 0)->count();

		$categoryCount = Category::count();

		return view('admin.dashboard.index', compact('employerCount', 'candidateCount', 'JobCount', 'activeJobCount', 'vacancyCount', 'jobApplicationCount', 'processingJobApplicationCount', 'interviewedJobApplicationCount', 'acceptedJobApplicationCount', 'declinedJobApplicationCount', 'categoryCount'));
	}
}

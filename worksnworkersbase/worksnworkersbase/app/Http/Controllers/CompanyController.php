<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    public function show($employer_id){
        $employerRole = Role::where('slug', 'employer')->firstOrFail();

        $company = User::where([
            'id' => $employer_id,
            'role_id' => $employerRole->id])
            ->whereNotNull('email_verified_at')
            ->firstOrFail();

        $otherCompanyIds = User::select('id')
            ->where('id', '!=', $company->id)
            ->where('role_id', $employerRole->id)
            ->whereNotNull('email_verified_at')
            ->get()
            ->pluck('id')->toArray();

        if(count($otherCompanyIds) > 5)
            $otherCompanyIds = array_rand($otherCompanyIds, 5);
        
        $otherCompanies = User::whereIn('id', $otherCompanyIds)->get();

        $companyJobs = Job::where('status', 1)
            ->where('employer_id', $company->id)
            ->where('deadline', '>=', date('Y-m-d'))
            ->limit(5)
            ->get();

        return view('frontend.company.show', compact('company', 'otherCompanies', 'companyJobs'));
    }
}

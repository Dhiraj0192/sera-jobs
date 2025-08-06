<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Job;
use Illuminate\Http\Request;

class JobController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $jobs = Job::get();

        return view('admin.jobs.index', compact('jobs'));
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Job $job)
    {
        return view('admin.jobs.show', compact('job'));
    }

    public function changeStatus(Request $request)
    {
        $id = $request->id;
        $job = Job::find($id);
        if ($job->status == 1) {
            $job->status = '0';
            $job->save();
            
            return response()->json(['title'=>'Success','message'=>'Job Dectivated Successfully !'], 200);
        }else{
            $job->status = '1';
            $job->save();

            return response()->json(['title'=>'Success','message'=>'Job Activated Successfully !'], 200);
        }
    }

    public function togglePremiumStatus(Request $request)
    {
        $id = $request->id;
        $job = Job::find($id);
        if ($job->premium == 1) {
            $job->premium = '0';
            $job->save();
            
            return response()->json(['title'=>'Success','message'=>'Job removed from premium successfully!'], 200);
        }else{
            $job->premium = '1';
            $job->save();

            return response()->json(['title'=>'Success','message'=>'Job added to premium successfuly!'], 200);
        }
    }

    public function toggleFeaturedStatus(Request $request)
    {
        $id = $request->id;
        $job = Job::find($id);
        if ($job->featured == 1) {
            $job->featured = '0';
            $job->save();
            
            return response()->json(['title'=>'Success','message'=>'Job removed from featured successfully!'], 200);
        }else{
            $job->featured = '1';
            $job->save();

            return response()->json(['title'=>'Success','message'=>'Job added to featured successfuly!'], 200);
        }
    }
    
}

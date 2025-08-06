<?php

namespace App\Http\Controllers\Candidate;

use App\Helpers\MediaHelper;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CvController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $user = Auth::user();

        return view('candidate.cv.index', compact('user'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'cv' => 'required|file|mimes:pdf,doc,docx|max:5120',
        ]);

        $user = Auth::user();

        if($request->hasFile('cv'))
        {
            $filelocation = MediaHelper::upload($request->file('cv'), 'user/cv', false, false);
            $cv_path = $filelocation['storage'];
            
            if(!empty($user->cv)){
                MediaHelper::destroy($user->cv);
            }

            $user->cv = $cv_path;

            if($user->save()){
                return redirect()->route('candidate.profile.index')->with('flash_success', 'CV uploaded successfully');
            }
        }

        return back()->with('flash_error', 'CV could not be uploaded.');
    }
}

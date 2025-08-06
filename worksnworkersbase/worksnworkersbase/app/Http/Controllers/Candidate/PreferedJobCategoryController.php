<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\PreferedJobCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PreferedJobCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $categories = Category::where('type', 'job')->orderBy('name')->get();

        $preferedJobCategories = PreferedJobCategory::where('candidate_id', Auth::user()->id)->pluck('category_id')->toArray();

        return view('candidate.prefered-job-categories.index', compact('categories', 'preferedJobCategories'));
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
            'categories' => ['required', 'array', 'min:1'],
        ]);

        // Delete unselected categories
        PreferedJobCategory::where('candidate_id', Auth::user()->id)->whereNotIn('category_id', $request->categories)->delete();

        foreach($request->categories as $category_id){
            if(!PreferedJobCategory::where('candidate_id', Auth::user()->id)->where('category_id', $category_id)->first())
                PreferedJobCategory::create(['category_id' => $category_id]);
        }

        return redirect()->route('candidate.prefered-job-categories.index')->with('flash_success', 'Preference updated successfully');
    }
}

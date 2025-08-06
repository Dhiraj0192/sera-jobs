<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Http\Requests\Candidate\WorkExperienceRequest;
use App\Models\WorkExperience;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class WorkExperienceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('candidate.work-experience.create');
    }

    public function getFields(Request $request){
        $index = $request->index;
        $oldInputsObj = $request->has('oldInputsString') ? json_decode($request->oldInputsString) : '';
        $errorsObj = $request->has('errors') ? json_decode($request->errors) : '';

        return view('candidate.work-experience.fields', compact('index', 'oldInputsObj', 'errorsObj'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
                'experience.*.organization' => 'required',
                'experience.*.location' => 'required',
                'experience.*.designation' => 'required',
                'experience.*.from' => 'required|date|date_format:Y-m-d',
                'experience.*.to' => 'nullable|required_without:experience.*.currently_working|date|date_format:Y-m-d|after:experience.*.from',
                'experience.*.currently_working' => 'nullable',
                'experience.*.description' => 'nullable|min:5'
            ], [], [
                // Attributes
                'experience.*.organization' => 'organization',
                'experience.*.location' => 'location',
                'experience.*.designation' => 'designation',
                'experience.*.from' => 'from',
                'experience.*.to' => 'to',
                'experience.*.currently_working' => 'currently_working',
                'experience.*.description' => 'description'
            ]
        );

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }

        $validatedData = $validator->validated();

        foreach($validatedData['experience'] as $key => $data){
            $model = new WorkExperience();
            $model->fill($data);

            $model->save();
        }
        
        return redirect()->route('candidate.profile.index')->with('flash_success', 'Work Experience added successfully.');


        // return back()->with('flash_error', 'Work Experience could not be added.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(WorkExperience $workExperience)
    {
        $workExperience->abortIfNotOwner();
        
        return view('candidate.work-experience.edit', compact('workExperience'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(WorkExperienceRequest $request, WorkExperience $workExperience)
    {
        $workExperience->abortIfNotOwner();

        $data = $request->all();
        
        $workExperience->fill($data);
        if($workExperience->save()){
            return redirect()->route('candidate.profile.index')->with('flash_success', 'Work Experience is updated successfully.');
        }

        return back()->with('flash_error', 'Work Experience could not be updated.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(WorkExperience $workExperience)
    {
        $workExperience->abortIfNotOwner();

        if($workExperience->delete()){
            return redirect()->route('candidate.profile.index')->with('flash_success', 'Work Experience deleted successfully.');
        }

        return back()->with('flash_error', 'Work Experience could not be deleted.');
    }
}

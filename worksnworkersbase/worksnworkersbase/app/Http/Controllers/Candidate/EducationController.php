<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Candidate\EducationRequest;
use App\Models\Education;
use Illuminate\Support\Facades\Validator;

class EducationController extends Controller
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
        return view('candidate.education.create');
    }

    public function getFields(Request $request){
        $index = $request->index;
        $oldInputsObj = $request->has('oldInputsString') ? json_decode($request->oldInputsString) : '';
        $errorsObj = $request->has('errors') ? json_decode($request->errors) : '';

        return view('candidate.education.fields', compact('index', 'oldInputsObj', 'errorsObj'));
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
                'education.*.institution' => 'required',
                'education.*.from' => 'required|date|date_format:Y-m-d',
                'education.*.to' => 'nullable|required_without:education.*.currently_studying|date|date_format:Y-m-d|after:education.*.from',
                'education.*.currently_studying' => 'nullable',
                'education.*.degree' => 'required',
                'education.*.subject' => 'required',
                'education.*.description' => 'nullable|min:5'
            ], [], [
                // Attributes
                'education.*.institution' => 'institution',
                'education.*.from' => 'from',
                'education.*.to' => 'to',
                'education.*.currently_studying' => 'currently_studying',
                'education.*.degree' => 'degree',
                'education.*.subject' => 'subject',
                'education.*.description' => 'description',
            ]
        );

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }

        $validatedData = $validator->validated();

        foreach($validatedData['education'] as $data){
            $model = new Education();
            $model->fill($data);

            $model->save();
        }

        return redirect()->route('candidate.profile.index')->with('flash_success', 'Education added successfully.');

        // return back()->with('flash_error', 'Education could not be added.');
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
    public function edit(Education $education)
    {
        $education->abortIfNotOwner();
        
        return view('candidate.education.edit', compact('education'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(EducationRequest $request, Education $education)
    {
        $education->abortIfNotOwner();

        $data = $request->all();
        
        $education->fill($data);
        if($education->save()){
            return redirect()->route('candidate.profile.index')->with('flash_success', 'Education is updated successfully.');
        }

        return back()->with('flash_error', 'Education could not be updated.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Education $education)
    {
        $education->abortIfNotOwner();

        if($education->delete()){
            return redirect()->route('candidate.profile.index')->with('flash_success', 'Education deleted successfully.');
        }

        return back()->with('flash_error', 'Education could not be deleted.');
    }
}

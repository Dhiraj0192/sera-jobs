<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Http\Requests\Candidate\SkillRequest;
use App\Models\Skill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SkillController extends Controller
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
        return view('candidate.skill.create');
    }

    public function getFields(Request $request){
        $index = $request->index;
        $oldInputsObj = $request->has('oldInputsString') ? json_decode($request->oldInputsString) : '';
        $errorsObj = $request->has('errors') ? json_decode($request->errors) : '';
        
        return view('candidate.skill.fields', compact('index', 'oldInputsObj', 'errorsObj'));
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
                'skill.*.skill' => 'required',
                'skill.*.level' => 'required|integer|min:1|max:100',
                'skill.*.description' => 'nullable'
            ], [], [
                // Attributes
                'skill.*.skill' => 'skill',
                'skill.*.level' => 'level',
                'skill.*.description' => 'description'
            ]
        );

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }

        $validatedData = $validator->validated();

        foreach($validatedData['skill'] as $data){
            $model = new Skill();
            $model->fill($data);

            $model->save();
        }

        return redirect()->route('candidate.profile.index')->with('flash_success', 'Skill added successfully.');

        // return back()->with('flash_error', 'Skill could not be added.');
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
    public function edit(Skill $skill)
    {
        $skill->abortIfNotOwner();
        
        return view('candidate.skill.edit', compact('skill'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(SkillRequest $request, Skill $skill)
    {
        $skill->abortIfNotOwner();

        $data = $request->all();
        
        $skill->fill($data);
        if($skill->save()){
            return redirect()->route('candidate.profile.index')->with('flash_success', 'Skill is updated successfully.');
        }

        return back()->with('flash_error', 'Skill could not be updated.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Skill $skill)
    {
        $skill->abortIfNotOwner();

        if($skill->delete()){
            return redirect()->route('candidate.profile.index')->with('flash_success', 'Skill deleted successfully.');
        }

        return back()->with('flash_error', 'Skill could not be deleted.');
    }
}

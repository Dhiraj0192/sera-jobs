<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Candidate\TrainingRequest;
use App\Models\Training;
use Illuminate\Support\Facades\Validator;

class TrainingController extends Controller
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
        return view('candidate.training.create');
    }

    public function getFields(Request $request){
        $index = $request->index;
        $oldInputsObj = $request->has('oldInputsString') ? json_decode($request->oldInputsString) : '';
        $errorsObj = $request->has('errors') ? json_decode($request->errors) : '';

        return view('candidate.training.fields', compact('index', 'oldInputsObj', 'errorsObj'));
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
                'training.*.institution' => 'required',
                'training.*.from' => 'required|date|date_format:Y-m-d',
                'training.*.to' => 'nullable|required_without:training.*.currently_studying|date|date_format:Y-m-d|after:training.*.from',
                'training.*.currently_studying' => 'nullable',
                // 'training.*.degree' => 'required',
                'training.*.subject' => 'required',
                'training.*.description' => 'nullable|min:5'
            ], [], [
                // Attributes
                'training.*.institution' => 'institution',
                'training.*.from' => 'from',
                'training.*.to' => 'to',
                'training.*.currently_studying' => 'currently_studying',
                // 'training.*.degree' => 'degree',
                'training.*.subject' => 'subject',
                'training.*.description' => 'description',
            ]
        );

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }

        $validatedData = $validator->validated();

        foreach($validatedData['training'] as $data){
            $model = new Training();
            $model->fill($data);

            $model->save();
        }

        return redirect()->route('candidate.profile.index')->with('flash_success', 'Training added successfully.');

        // return back()->with('flash_error', 'Training could not be added.');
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
    public function edit(Training $training)
    {
        $training->abortIfNotOwner();
        
        return view('candidate.training.edit', compact('training'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(TrainingRequest $request, Training $training)
    {
        $training->abortIfNotOwner();

        $data = $request->all();
        
        $training->fill($data);
        if($training->save()){
            return redirect()->route('candidate.profile.index')->with('flash_success', 'Training is updated successfully.');
        }

        return back()->with('flash_error', 'Training could not be updated.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Training $training)
    {
        $training->abortIfNotOwner();

        if($training->delete()){
            return redirect()->route('candidate.profile.index')->with('flash_success', 'Training deleted successfully.');
        }

        return back()->with('flash_error', 'Training could not be deleted.');
    }
}

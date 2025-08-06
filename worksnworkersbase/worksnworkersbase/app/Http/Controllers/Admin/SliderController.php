<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\MediaHelper;
use App\Http\Controllers\Controller;
use App\Models\Slider;
use Illuminate\Http\Request;
use Intervention\Image\Facades\Image;

class SliderController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $sliders = Slider::all();
        return view('admin.sliders.index',compact('sliders'));
    }

    public function create()
    {
        return view('admin.sliders.create');
    }
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'image' => 'required',
        ]);

        $data = $request->except(['image']);

        if(!$request->has('order_by') || $request->order_by == null)
            $data['order_by'] = 0;

        if($request->hasFile('image')){
            $filelocation = MediaHelper::upload($request->file('image'), 'sliders');
            $img_path = $filelocation['storage'];

            $data['image'] = $img_path;
        }

        if(Slider::create($data)){
            toast()->success('Slider created successfully.');

            return redirect()->route('admin.sliders.index');
        }

        toast()->error('Slider could not be created.');

        return back();
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Slider $slider)
    {
        return view('admin.sliders.show', compact('slider'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Slider $slider)
    {
        return view('admin.sliders.edit', compact('slider'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Slider $slider)
    {
        $this->validate($request, [
            'title' => 'nullable',
        ]);
        
        $data = $request->except(['image']);

        if(!$request->has('order_by') || $request->order_by == null)
            $data['order_by'] = 0;

        if($request->hasFile('image')){
            $filelocation = MediaHelper::upload($request->file('image'), 'sliders');
            $img_path = $filelocation['storage'];

            $data['image'] = $img_path;

            if(!empty($slider->image)){
                MediaHelper::destroy($slider->image);
            }
        }

        $slider->fill($data);

        if($slider->save($data)){
            toast()->success('Slider updated successfully.');

            return redirect()->route('admin.sliders.index');
        }

        toast()->error('Slider could not be updated.');

        return back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Slider $slider)
    {
        if(!empty($slider->image)){
            MediaHelper::destroy($slider->image);
        }

        if($slider->delete()){
            toast()->success('Slider deleted successfully.');
            return redirect()->route('admin.sliders.index');
        }

        toast()->error('Slider could not be deleted.');
        return back();
    }

    public function changeStatus(Request $request)
    {
        $id = $request->id;
        $slider = Slider::find($id);
        if ($slider->status == 1) {
            $slider->status = '0';
            $slider->save();
            
            return response()->json(['title'=>'Success','message'=>'Slider Dectivated Successfully !'], 200);
        }else{
            $slider->status = 1;
            $slider->save();

            return response()->json(['title'=>'Success','message'=>'Slider Activated Successfully !'], 200);
        }
    }
}

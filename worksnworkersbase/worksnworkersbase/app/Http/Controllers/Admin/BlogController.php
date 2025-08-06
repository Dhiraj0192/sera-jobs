<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\MediaHelper;
use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index()
    {
        $blogs = Blog::all();
        return view('admin.blogs.index', compact('blogs'));
    }

    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function create()
    {
        return view('admin.blogs.create');
    }

    /**
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
            'image' => 'nullable|image|mimes:jpeg,jpg,png|max:5120',
        ]);

        $data = $request->except(['image']);

        if($request->hasFile('image')){
            $filelocation = MediaHelper::upload($request->file('image'), 'blogs', true, true);
            $img_path = $filelocation['storage'];

            $data['image'] = $img_path;
        }
        
        if(Blog::create($data)){
            toast()->success('Blog created successfully.');

            return redirect()->route('admin.blogs.index');
        }

        toast()->error('Blog could not be created.');

        return back();
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $blog = Blog::findOrFail($id);

        return view('admin.blogs.show', compact('blog'));
    }

    /**
     * @param $id
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function edit($id)
    {
        try{
            $id = (int)$id;
            $blog = Blog::find($id);
            if($blog->count() >0)
            {
                return view('admin.blogs.edit', compact('blog'));
            }
            else{
                toastr()->success('Id could not be obtained!', 'Error');
                return back();
            }

        }catch (\Exception $e) {
            $exception = $e->getMessage();
            session()->flash('error', 'EXCEPTION :' . $exception);
        }
        return view('admin.blogs.edit');
    }

    /**
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Illuminate\Validation\ValidationException
     */
    public function update(Request $request, $id)
    {
        $blog = Blog::findOrFail($id);

        $this->validate($request, [
            'name' => 'required',
            'image' => 'nullable|image|mimes:jpeg,jpg,png|max:5120',
        ]);

        $data = $request->except(['image']);

        if($request->hasFile('image')){
            $filelocation = MediaHelper::upload($request->file('image'), 'blogs', true, true);
            $img_path = $filelocation['storage'];
            
            if(!empty($blog->image)){
                MediaHelper::destroy($blog->image);
            }

            $data['image'] = $img_path;
        }

        $blog->fill($data);

        if($blog->save()){
            toast()->success('Blog updated successfully.');

            return redirect()->route('admin.blogs.index');
        }

        toast()->error('Blog could not be updated.');

        return back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $blog = Blog::findOrFail($id);

        if(!empty($blog->image)){
            MediaHelper::destroy($blog->image);
        }

        if($blog->delete()){
            toast()->success('Blog Successfully Deleted!');

            return redirect()->route('admin.blogs.index');
        }

        toast()->error('Blog could not be deleted.');

        return back();
    }

    public function changeStatus(Request $request)
    {
        $id = $request->id;
        $blog = Blog::find($id);
        if ($blog->status == 'active') {
            $blog->status = 'inactive';
            $blog->save();
            
            return response()->json(['title'=>'Success','message'=>'Blog Dectivated Successfully !'], 200);
        }else{
            $blog->status = 'active';
            $blog->save();

            return response()->json(['title'=>'Success','message'=>'Blog Activated Successfully !'], 200);
        }
    }
}

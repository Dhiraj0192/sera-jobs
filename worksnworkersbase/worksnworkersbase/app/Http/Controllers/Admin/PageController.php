<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Repositories\PageRepository;
use Illuminate\Http\Request;
use Intervention\Image\Facades\Image;
use App\Helpers\CommonHelper;
use App\Helpers\MediaHelper;

class PageController extends Controller
{

    private $pageRepository;

    public function __construct(PageRepository $pageRepository)
    {
        $this->pageRepository = $pageRepository;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $pages = $this->pageRepository->all();

        return view('admin.pages.index',compact('pages'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $pages = $this->pageRepository->all();

        return view('admin.pages.create', compact('pages'));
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
            'name' => 'required',
        ]);

        $data = $request->except(['image']);
        $data['parent_id'] = $request->parent_id == null ? 0 : $request->parent_id;

        if($request->hasFile('image')){
            $filelocation = MediaHelper::upload($request->file('image'), 'pages', true, true);
            $img_path = $filelocation['storage'];
            
            $data['image'] = $img_path;
        }

        if(Page::create($data)){
            toast()->success('Page created successfully.');

            return redirect()->route('admin.pages.index');
        }

        toast()->error('Page could not be created.');

        return back();
    }

    /**
     * Check if folder exists. Create if folder does not exists.
     */
    private function checkFolder()
    {
        $imageFolder = Page::imagePath();
        if (!file_exists($imageFolder)) mkdir($imageFolder, 0777, true);
    }

    /**
     * @param $imageFile
     * @return string
     */
    private function uploadImage($imageFile, $resize = true)
    {
        $image = Image::make($imageFile->getPathName());
        $extension = $imageFile->getClientOriginalExtension();
        $imageName = 'page-' . time() . '-' . mt_rand() . '.' . strtolower($extension);
        $imagePath = Page::imagePath() . '/' . $imageName;
        // $image->resize(1920, 683)->save($imagePath);
        if($resize)
            $image->resize(1920, 683);
            
        $image->save($imagePath);
        
        return $imageName;
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        try{
            $id = (int)$id;
            $page = $this->pageRepository->findById($id);
            if($page)
            {
                $title = "View Page";
                return view('admin.pages.show', compact('page','title'));
            }
            else{
                session()->flash('error','Id could not be obtained!');
                return back();
            }

        }catch (\Exception $e) {
            $exception = $e->getMessage();
            session()->flash('error', 'EXCEPTION :' . $exception);
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        try{
            $id = (int)$id;
            $page = $this->pageRepository->findById($id);
            $pages = $this->pageRepository->parentPage();
            if($page)
            {
                $title = "Edit Page";
                return view('admin.pages.edit', compact('page','pages','title'));
            }
            else{
                session()->flash('error','Id could not be obtained!');
                return back();
            }

        }catch (\Exception $e) {
            $exception = $e->getMessage();
            session()->flash('error', 'EXCEPTION :' . $exception);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $page = Page::findOrFail($id);

        $request->validate([
            'name' => 'required',
        ]);

        $data = $request->except(['image']);
        $data['parent_id'] = $request->parent_id == null ? 0 : $request->parent_id;

        if($request->hasFile('image')){
            $filelocation = MediaHelper::upload($request->file('image'), 'pages', true, true);
            $img_path = $filelocation['storage'];
            
            if(!empty($page->image)){
                MediaHelper::destroy($page->image);
            }

            $data['image'] = $img_path;
        }

        $page->fill($data);

        if($page->save()){
            toast()->success('Page updated successfully.');

            return redirect()->route('admin.pages.index');
        }

        toast()->error('Page could not be updated.');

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
        try {
            $id = (int)$id;
            $page = $this->pageRepository->findById($id);
            $pages = $this->pageRepository->childPage($page->id);
            if ($pages->count()>0) {
                toast()->error('Can not Delete this Page. It Have child Page');
                return back();
            } else {
                if(!empty($page->image)){
                    MediaHelper::destroy($page->image);
                }
                
                $page->delete();

                toast()->success('Page Successfully Deleted!');
                return back();
            }
            
         } catch (\Exception $e) {
            return $e->getMessage();
            session()->flash('error', 'Exception : ' . $e);
          }
    }

    public function changeStatus(Request $request)
    {
        $id = $request->id;
        $page = Page::find($id);
        if ($page->status == 'active') {
            $page->status = 'inactive';
            $page->save();
            
            return response()->json(['title'=>'Success','message'=>'Page Dectivated Successfully !'], 200);
        }else{
            $page->status = 'active';
            $page->save();

            return response()->json(['title'=>'Success','message'=>'Page Activated Successfully !'], 200);
        }
    }


    public function subPage($id)
    {
         try {
                $id = (int)$id;
                $title = "Child Page";
                $childs = $this->pageRepository->childPage($id);
                return view('admin.pages.subpage',compact('childs','title'));

            } catch (\Exception $e) {
                $exception = $e->getMessage();
                session()->flash('error', 'EXCEPTION :' . $exception);
            }
    }

    public function mdMessage(){
        $pages = $this->pageRepository->parentPage();
            
        $title = "Edit Message from MD/Chairman";

        $page = Page::where('slug', 'message-from-mdchairman')->first();
        if(!$page){
            $page = new Page();
            $page->name = 'Message from MD/Chairman';
            $page->slug = 'message-from-mdchairman';
            $page->save();
        }

        return view('admin.pages.edit-md-message', compact('page','pages','title'));
    }
    public function updateMdMessage(Request $request, $id)
    {
        $validateData = $request->validate([
            'name' => 'required',
        ]);

        $id = (int)$id;
        try {
            if ($request['parent_id']==NULL){
                $request['parent_id']='0';
            }
            $page = $this->pageRepository->findById($id);
            $oldValue = $this->pageRepository->findById($id);

            if ($page) {
                if ($request->hasFile('page_image')) {
                $this->checkFolder();
                $request['image'] = $this->uploadImage($request->file('page_image'), false);
                $pageImageSuccess = true;
            }
            $update = $page->fill($request->all())->save();
            if ($update) {
                    if (isset($pageImageSuccess)) {
                        if ($oldValue->image != null)
                            @unlink(public_path() . '/uploads/' . Page::IMAGE_FOLDER . '/' . $oldValue->image);
                    }
                    session()->flash('success', 'Page Successfully Updated!');
                    return redirect(route('admin.pages.index'));
                } else {
                    session()->flash('error', 'Page could not be update!');
                    return back();
                }
            }
        } catch (\Exception $e) {
            $exception = $e->getMessage();
            session()->flash('error', 'EXCEPTION:' . $exception);
            return back();
        }
    }    
}

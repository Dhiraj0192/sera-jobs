<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\MediaHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CategoryRequest;
use App\Models\Category;
use App\Repositories\CategoryRepository;
use Illuminate\Http\Request;

/**
 * Class CategoryController
 * @package App\Http\Controllers\Admin
 */
class CategoryController extends Controller
{
    public function __construct(CategoryRepository $categories)
    {
        $this->categories = $categories;
    }
    
    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index()
    {
        $categories = Category::all();

        return view('admin.categories.index', compact('categories'));
    }

    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function create()
    {
        $parentsSelect = $this->categories->category_list_for_categoryEntry(0, 0, '');

        return view('admin.categories.create', compact('parentsSelect'));
    }

   
    /**
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(CategoryRequest $request)
    {
        $data = $request->except(['image', 'featured', 'menu']);
        $data['featured'] = $request->has('featured') ? 1 : 0;
        $data['menu'] = $request->has('menu') ? 1 : 0;
        $data['type'] = 'job';

        if($request->hasFile('image')){
            $filelocation = MediaHelper::upload($request->file('image'), 'category', true, true);
            $img_path = $filelocation['storage'];
            
            $data['image'] = $img_path;
        }

        if(Category::create($data)){
            toast()->success('Category created successfully.');

            return redirect()->route('admin.categories.index');
        }

        toast()->error('Category could not be created.');

        return back();
    }

    /**
     * @param $id
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function edit(Category $category)
    {
        $parentsSelect = $this->categories->category_list_for_categoryEntry(0, 0, $category->parent_id);
        return view('admin.categories.edit', compact('category','parentsSelect'));
    }

    /**
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Illuminate\Validation\ValidationException
     */
    public function update(CategoryRequest $request, Category $category)
    {
        $data = $request->except(['image', 'featured', 'menu']);
        $data['featured'] = $request->has('featured') ? 1 : 0;
        $data['menu'] = $request->has('menu') ? 1 : 0;
        $data['type'] = 'job';

        if($request->hasFile('image')){
            $filelocation = MediaHelper::upload($request->file('image'), 'category', true, true);
            $img_path = $filelocation['storage'];
            
            if(!empty($category->image)){
                MediaHelper::destroy($category->image);
            }

            $data['image'] = $img_path;
        }

        $category->fill($data);

        if($category->save()){
            toast()->success('Category updated successfully.');

            return redirect()->route('admin.categories.index');
        }

        toast()->error('Category could not be updated.');

        return back();
    }

    /**
     * @param $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id)
    {
        $category = Category::findOrFail($id);

        $category = Category::with('jobs')->find($id);
        if (count($category->jobs) <= 0) {
            if(!empty($category->image)){
                MediaHelper::destroy($category->image);
            }

            if($category->delete()){
                toast()->success('Category deleted successfully.');
    
                return redirect()->route('admin.categories.index');
            }
    
            toast()->error('Category could not be deleted.');
    
            return back();
        } else {
            toast()->error('Category coud not be Delete!','Error');
            return back();
        }
    }

    /* public function selectChild()
    {
        $child_view = $this->categories->category_list_for_categoryEntry(0, 0, '');
        return json_encode($child_view);
    } */
}

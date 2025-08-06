<?php

namespace App\Http\Controllers;

// use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Page;
use App\Models\Partner;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Slider;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CategoryController extends Controller
{
    protected $pageSize = 12;

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $categories = Category::where('type', 'job')
            ->withCount('active_jobs')
            ->orderBy('active_jobs_count', 'DESC')
            ->paginate($this->pageSize);

        return view('frontend.category.index', compact('categories'));
    }
    
}

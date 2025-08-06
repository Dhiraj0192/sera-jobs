<?php

namespace App\Http\Controllers;

use App\Models\Page;

class PageController extends Controller
{
    public function show($slug)
    {
        $model = Page::where('slug', $slug)->firstOrFail();

        return view('frontend.page.show', compact('model'));
    }

    public function aboutUs(){
        $model = Page::where('slug', 'about-us')->firstOrFail();

        return view('frontend.page.about-us', compact('model'));
    }
}

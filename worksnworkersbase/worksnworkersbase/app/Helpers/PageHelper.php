<?php

namespace App\Helpers;

use Illuminate\Support\Facades\DB;
use App\Models\Page;

class PageHelper
{
    public static function getChildPagesFromParentSlug($slug)
    {
        $result = false;

        $page = self::getPageBySlug($slug);

        if($page){
            $order = [
                'field' => 'order_by',
                'sortOrder' => 'asc'
            ];

            $result = Page::getChildPage($page->id, $order);
        }

        return $result;
    }

    public static function getPageBySlug($slug)
    {
        $page = Page::where('slug', $slug)->where('status', 'active')->first();
        return $page;
    }
}

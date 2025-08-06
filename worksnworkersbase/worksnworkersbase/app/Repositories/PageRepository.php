<?php
namespace App\Repositories;

use App\Models\Page;
use Illuminate\Http\Request;

class PageRepository{

    private $page;

    public function __construct(Page $page)
    {
        $this->page = $page;
    }

    public function all()
    {
        return $this->page->orderby('id','desc')->get();
    }

    public function findById($id)
    {
        return $this->page->find($id);
    }

    public function activePage()
    {
        return $this->page->where('status','active')
                    ->orderby('order_by','desc')
                     ->get();
    }

    public function parentPage()
    {
        return $this->page->where('parent_id','=',0)
                    ->orderby('order_by','desc')
                    ->get();
    }

    public function childPage($id)
    {
        return $this->page->where('parent_id',$id)
                    ->orderby('order_by','desc')
                    ->get();
    }

}
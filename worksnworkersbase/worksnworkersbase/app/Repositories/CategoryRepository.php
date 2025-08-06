<?php
namespace App\Repositories;

use App\Models\Category;

class CategoryRepository 
{
    public function __construct(Category $category)
    {
        $this->model = $category;
    }


    public function category_list_for_categoryEntry($parentId, $level, $selected)
    {
    	 $categories = $this->model
            ->where('parent_id', $parentId)
            ->get();
        // $returnList = '<select class="form-control" name="parent_id" data-live-search="true" id="parent_id">';
        $returnList = '<option value="0" selected>Parent Itself</option>';
        foreach ($categories as $category) {
                if ($selected > 0 && $selected == $category->id) {
                    $selected_option = 'selected="selected"';
                } else {
                    $selected_option = "";
                }

                $returnList .= '<option value="' . $category->id . '" ' . $selected_option . '>' .
                    str_repeat('&nbsp;>>&nbsp;', $level) . $category->name . '</option>';
                $returnList .= self::subcategory_list_for_categoryEntry($category->id, $level + 1, $selected);
        }
        // $returnList .= '</select>';
        return $returnList;
    }
      public function subcategory_list_for_categoryEntry($parentId, $level, $selected = 0)
    {
        $subcategories = $this->model
            ->where('parent_id', $parentId)
            ->get();
        $returnList = '';
        foreach ($subcategories as $subcategory) {
                if ($selected > 0 && $selected == $subcategory->id) {
                    $selected_option = 'selected="selected"';
                } else {
                    $selected_option = "";
                }
                $returnList .= '<option value="' . $subcategory->id . '" ' . $selected_option . '>' .
                    str_repeat('&nbsp;>>&nbsp;', $level) . $subcategory->name . '</option>';
                $returnList .= self::subcategory_list_for_categoryEntry($subcategory->id, $level + 1, $selected);

        }
        return $returnList;
    }
  
     public function parent_list_for_categoryEntry($parentId, $level, $selected)
    {
        $categories = $this->model
            ->where('parent_id', $parentId)
            ->orderby('id', 'asc')
            ->get();
        $returnList = '<select name="category_id" data-placeholder="Parent Itself/Select Categories" class="form-control select-search" data-fouc>';
        // $returnList .= '<option value="category_id" selected>Parent Itself</option>';
        foreach ($categories as $category) {
            if ($selected > 0 && $selected == $category->id) {
                $selected_option = 'selected="selected"';
            } else {
                $selected_option = "";
            }
            if(count($category->children) == 0){
            $returnList .= '<option value="' . $category->id . '" ' . $selected_option . '>'. $category->name . '</option>';
            }
            $returnList .= self::subparent_list_for_categoryEntry( $category->id, $level + 1, $selected, $category->name);


        }
        $returnList .= '</select>';
        return $returnList;
    }

    public function subparent_list_for_categoryEntry($parentId, $level, $selected = 0, $category_name = null)
    {
        $subcategories = $this->model
            ->where('parent_id', $parentId)
            ->orderby('id', 'desc')
            ->get();
        $returnList = '';
        foreach ($subcategories as $subcategory) {
            if ($selected > 0 && $selected == $subcategory->id) {
                $selected_option = 'selected="selected"';
            } else {
                $selected_option = "";
            }
         if(count($subcategory->children) == 0){
            $returnList .= '<option value="' . $subcategory->id . '" ' . $selected_option . '>'.$category_name.'>>'.$subcategory->name. '</option>';
         }  
            $returnList .= self::subparent_list_for_categoryEntry($subcategory->id, $level + 1, $selected,$category_name.'>>'.$subcategory->name);
        }
        return $returnList;
    }
}
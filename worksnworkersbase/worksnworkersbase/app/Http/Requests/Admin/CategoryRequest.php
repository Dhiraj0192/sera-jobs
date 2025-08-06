<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class CategoryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required',
            'image' => 'nullable|image|mimes:jpeg,jpg,png|max:5120',
            'parent_id' => 'nullable',
            'description' => 'nullable',
            'type' => 'nullable',
            'featured' => 'nullable',
            'menu' => 'nullable',
            'order' => 'nullable',
        ];
    }
}

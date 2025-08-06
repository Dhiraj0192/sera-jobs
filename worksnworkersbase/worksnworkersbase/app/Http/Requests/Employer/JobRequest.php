<?php

namespace App\Http\Requests\Employer;

use Illuminate\Foundation\Http\FormRequest;

class JobRequest extends FormRequest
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
            'title' => 'required',
            'category_id' => 'required',
            'salary_negotiable' => 'nullable',
            'min_salary' => 'required_without:salary_negotiable|integer',
            'max_salary' => 'required_without:salary_negotiable|integer',
            'experience' => 'nullable|integer',
            'location' => 'required',
            'description' => 'required|min:20',
            'job_specification' => 'nullable|min:20',
            'job_type' => 'required',
            'job_level' => 'required',
            'qualification' => 'required',
            'deadline' => 'required|date|date_format:Y-m-d',
            'vacant_post' => 'required|integer',
        ];
    }

    public function messages()
    {
        return [];
    }

    /**
    * Get custom attributes for validator errors.
    *
    * @return array
    */
    public function attributes()
    {
        return [
            'category_id' => 'category',
            'description' => 'job description',
            'vacant_post' => 'no. of candidates',
        ];
    }
}

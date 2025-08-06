<?php

namespace App\Http\Requests\Candidate;

use Illuminate\Foundation\Http\FormRequest;

class WorkExperienceRequest extends FormRequest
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
            'organization' => 'required',
            'location' => 'required',
            'designation' => 'required',
            'from' => 'required|date|date_format:Y-m-d',
            'to' => 'nullable|required_without:currently_working|date|date_format:Y-m-d|after:from',
            'currently_working' => 'nullable',
            'description' => 'nullable|min:5'
        ];
    }
}

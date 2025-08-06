<?php

namespace App\Http\Requests\Candidate;

use Illuminate\Foundation\Http\FormRequest;

class EducationRequest extends FormRequest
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
            'institution' => 'required',
            'from' => 'required|date|date_format:Y-m-d',
            'to' => 'nullable|required_without:currently_studying|date|date_format:Y-m-d|after:from',
            'currently_studying' => 'nullable',
            'degree' => 'required',
            'subject' => 'required',
            'description' => 'nullable|min:5'
        ];
    }
}

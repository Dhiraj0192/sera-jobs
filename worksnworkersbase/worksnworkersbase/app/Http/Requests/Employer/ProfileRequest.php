<?php

namespace App\Http\Requests\Employer;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\RequiredIf;

class ProfileRequest extends FormRequest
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
            'email' => 'required|email|unique:users,email,'.Auth::user()->id,
            'phone' => ['required', 'unique:users,phone,'.Auth::user()->id],
            'address' => 'required',
            'image' => 'nullable|image|mimes:jpeg,jpg,png|max:5120',
            'password' => ['sometimes', new RequiredIf(!empty($this->new_password)), function ($attribute, $value, $fail) {
                if (!empty($value) && !Hash::check($value, Auth::user()->password)) {
                    $fail('Current Password didn\'t match');
                }
            }],
            'new_password' => 'nullable|confirmed|min:6',
            'established_date' => 'nullable|date|date_format:Y-m-d',
            'land_line_number' => ['nullable', 'unique:employer_details,land_line_number,'.Auth::user()->employerDetail->id],
            'team_size' => 'nullable',
            'description' => 'required',
            'facebook' => 'nullable|url',
            'twitter' => 'nullable|url',
            'linkedin' => 'nullable|url',
            'instagram' => 'nullable|url',
            'website' => 'nullable|url',

        ];
    }

    /**
    * Get custom attributes for validator errors.
    *
    * @return array
    */
    public function attributes()
    {
        return [
            'phone' => 'mobile number',
        ];
    }
}

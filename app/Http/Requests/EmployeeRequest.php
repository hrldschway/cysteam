<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EmployeeRequest extends FormRequest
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
            'first_name' => ['bail', 'required'],
            'middle_name' => ['bail', 'nullable'],
            'last_name' => ['bail', 'required'],
            'gender' => ['bail', 'nullable'],
            'birthday' => ['bail', 'nullable', 'date'],
            'contact_number' => ['bail', 'nullable', 'numeric'],
            'address' => ['bail', 'nullable'],
        ];
    }
}

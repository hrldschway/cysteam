<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EmployeeJobRequest extends FormRequest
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
            'employee_id' => ['bail', 'required'],
            'id_number' => ['bail', 'required'],
            'date_of_joining' => ['bail', 'date', 'required'],
            'department_id' => ['bail', 'required'],
            'employee_status' => ['bail', 'required'],
            'employee_rate_id' => ['bail', 'required'],
            'designation' => ['bail', 'required']
        ];
    }
}

<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EmployeeBenefitRequest extends FormRequest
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
            'employee_benefit_type_id' => ['bail', 'required'],
            'employee_share_amount' => ['bail', 'required', 'numeric', 'min:0'],
            'employer_share_amount' => ['bail', 'required', 'numeric', 'min:0'],
            'is_based_on_salary' => ['bail', 'boolean', 'required']
        ];
    }
}

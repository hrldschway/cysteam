<?php

namespace App\Http\Requests;

use App\Rules\EmployeeUnique;
use Illuminate\Foundation\Http\FormRequest;

class PayslipRequest extends FormRequest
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
            'payroll_id' => ['bail', 'required', 'exists:payrolls,id'],
            'employee_id' => ['bail', 'required', 'exists:employees,id', ($this->isMethod('post') ? new EmployeeUnique($this->route('payroll')) : null)],
            'remarks' => ['nullable'],
        ];
    }
}

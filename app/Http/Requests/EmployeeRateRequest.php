<?php

namespace App\Http\Requests;

use App\Enums\EmployeeType;
use App\Enums\PayType;
use BenSampo\Enum\Rules\EnumValue;
use Illuminate\Foundation\Http\FormRequest;

class EmployeeRateRequest extends FormRequest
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
            'name' => ['bail', 'required'],
            'employee_type' => ['bail', 'required'],
            'salary_rate' => ['bail', 'required', 'numeric'],
            'pay_type' => ['bail', 'required']
        ];
    }
}

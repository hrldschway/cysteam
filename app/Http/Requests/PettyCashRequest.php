<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PettyCashRequest extends FormRequest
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
            'employee_id' => ['bail', 'required', 'exists:employees,id'],
            'budget_amount' => ['bail', 'required', 'numeric', 'min:0.1'],
            'description' => ['bail', 'required'],
            'mode_of_payment' => ['bail', 'required'],
            'bank_name' => ['bail', 'nullable'],
            'check_number' => ['bail', 'nullable'],
        ];
    }

    protected function getValidatorInstance()
    {
        $validator = parent::getValidatorInstance();
        $validator->sometimes(['bank_name', 'check_number'], 'required', function($input) {
            return $input->mode_of_payment == 'Check';
        });

        return $validator;
    }
}

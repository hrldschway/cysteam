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
        ];
    }
}

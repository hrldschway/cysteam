<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ChartOfAccountRequest extends FormRequest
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
            'parent_id' => ['bail', 'nullable', 'exists:chart_of_accounts,id'],
            'name' => ['bail', 'required'],
            'code' => ['bail', 'nullable'],
            'account_type' => ['bail', 'required'],
            'financial_statement_classification' => ['bail', 'required'],
            'notes_classification' => ['bail', 'required'],
            'account_number' => ['bail', 'required'],
            'module' => ['bail', 'nullable'],
        ];
    }
}

<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DebtRequest extends FormRequest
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
            'customer_id' => ['bail', 'required', 'exists:customers,id'],
            'amount_due' => ['bail', 'required', 'numeric', 'min:0.1'],
            'due_date_at' => ['bail', 'required', 'date'],
            'remarks' => ['nullable']
        ];
    }
}

<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AccountPayableRequest extends FormRequest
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
            'partner_id' => ['bail', 'required'],
            'amount' => ['bail', 'required', 'numeric'],
            'due_date_at' => ['bail', 'nullable', 'date'],
            'reference' => ['nullable'],
            'remarks' => ['nullable']
        ];
    }
}

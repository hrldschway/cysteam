<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CollectionRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'amount' => [
                'bail',
                'required',
                'numeric',
                'between:0,999999.99'
            ],
            'amount_to_words' => ['required'],
            'date' => ['bail', 'required', 'date'],
            'business_style' => ['nullable'],
            'payment_for' => ['nullable'],
            'is_payment' => ['bail', 'nullable'],
            'bank' => ['bail', 'nullable'],
            'check_number' => ['bail', 'nullable']
        ];
    }
}

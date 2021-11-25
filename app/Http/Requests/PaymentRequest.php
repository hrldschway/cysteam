<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PaymentRequest extends FormRequest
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
            'amount' => [
                'bail',
                'required',
                'numeric',
                'between:0,9999999999.99',
                'min:0'
            ],
            'amount_to_words' => ['required'],
            'business_style' => ['nullable'],
            'payment_for' => ['nullable'],
            'is_full' => ['bail', 'nullable'],
            'payment_type' => ['bail', 'required'],
            'bank' => ['bail', 'nullable'],
            'check_number' => ['bail', 'nullable'],
            'date' => ['bail', 'required', 'date'],
            'collection_transaction_id' => ['nullable'],
        ];
    }
}

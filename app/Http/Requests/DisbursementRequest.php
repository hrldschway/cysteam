<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DisbursementRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
			'total_payable' => ['bail', 'required'],
            'particulars' => ['bail', 'nullable'],
            'transaction' => ['bail', 'nullable'],
            'amount' => ['bail', 'required', 'numeric', 'lte:total_payable', 'min:1'],
            'bank_name' => ['bail', 'nullable'],
            'mode_of_payment' => ['bail', 'required'],
            'check_number' => ['bail', 'nullable'],
            'reference' => ['bail', 'nullable'],
			'payableTransactions' => ['required'],
            'petty_cash' => ['bail', 'nullable', 'exists:petty_cashes,id']
        ];
    }
}

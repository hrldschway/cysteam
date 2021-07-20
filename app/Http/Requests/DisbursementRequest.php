<?php

namespace App\Http\Requests;

use App\Enums\PayableTransaction;
use App\Enums\TransactionType;
use BenSampo\Enum\Rules\EnumValue;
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
            'amount' => ['bail', 'required', 'numeric', 'lte:total_payable'],
            'bank_name' => ['bail', 'nullable'],
            'mode_of_payment' => ['bail', 'required'],
            'check_number' => ['bail', 'nullable'],
            'reference' => ['bail', 'nullable'],
			'payableTransactions' => ['required']
        ];
    }
}

<?php

namespace App\Http\Requests;

use App\Enums\AccountType;
use App\Enums\PaymentTerms;
use App\Enums\PurchaseOrderModeOfPayment;
use BenSampo\Enum\Rules\EnumValue;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PurchaseOrderRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'terms' => ['bail', 'required', new EnumValue(PaymentTerms::class)],
            'mode_of_payment' => ['bail', 'required', new EnumValue(PurchaseOrderModeOfPayment::class)],
            'bank' => ['bail', 'nullable', 'required_if:mode_of_payment,==,' . PurchaseOrderModeOfPayment::CHECK()],
            'check_number' => ['bail', 'nullable', 'required_if:mode_of_payment,==,' . PurchaseOrderModeOfPayment::CHECK()],
            'due_date_at' => ['bail', 'required', 'date'],
            'account_type' => ['bail', 'required', new EnumValue(AccountType::class)],
            'is_paid' => ['bail', 'nullable'],
            'expected_delivery_at' => ['bail', 'nullable', 'date']
        ];
    }
}

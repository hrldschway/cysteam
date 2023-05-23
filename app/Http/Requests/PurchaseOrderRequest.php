<?php

namespace App\Http\Requests;

use App\Enums\AccountType;
use App\Enums\PaymentTerms;
use App\Enums\PurchaseOrderModeOfPayment;
use BenSampo\Enum\Rules\EnumValue;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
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
            'description' => ['bail', 'nullable'],
            'supplier_receipt_type' => ['bail', 'nullable'],
            'supplier_receipt_number' => ['bail', 'nullable'],
            'due_date_at' => ['bail', 'required', 'date'],
            'is_paid' => ['bail', 'nullable'],
            'expected_delivery_at' => ['bail', 'nullable', 'date']
        ];
    }
}

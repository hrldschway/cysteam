<?php

namespace App\Http\Requests;

use App\Enums\PaymentTerms;
use App\Enums\VatType;
use BenSampo\Enum\Rules\EnumValue;
use Illuminate\Foundation\Http\FormRequest;

class SupplierRequest extends FormRequest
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
            'name' => ['bail', 'required'],
            'email' => ['bail', 'nullable'],
            'address' => ['bail', 'nullable'],
            'contacts' => ['bail', 'required', 'digits_between:11,13'],
            'tin' => ['bail', 'required', 'min:9', 'max:12'],
            'mode_of_payment' => ['bail', 'required'],
            'terms' => ['bail', 'required', new EnumValue(PaymentTerms::class)],
            'is_principal' => ['bail', 'required'],
            'withholding_tax' => ['bail', 'numeric'],
            'vat_type' => ['bail', 'nullable', new EnumValue(VatType::class)],
            'is_vatable' => ['bail', 'required']
        ];
    }
}

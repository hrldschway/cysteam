<?php

namespace App\Http\Requests;

use App\Enums\PaymentTerms;
use BenSampo\Enum\Rules\EnumValue;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;

class CustomerRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'barangay_id' => ['bail', 'nullable', 'exists:barangays,id'],
            'customer_category_id' => ['bail', 'nullable', 'exists:customer_categories,id'],
            'municipality_id' => ['bail', 'nullable', 'exists:municipalities,id'],
            'sub_inventory_id' => ['nullable', 'exists:sub_inventories,id'],
            'company' => ['bail', 'required'],
            'contact_number' => ['bail', 'nullable', 'digits_between:11,13'],
            'credit_limit' => ['bail', 'nullable', 'numeric'],
            'details' => ['bail', 'nullable'],
            'email' => ['bail', 'email', 'nullable'],
            'date_of_birth' => ['date', 'nullable'],
            'extension_name' => ['bail', 'nullable'],
            'mode_of_payment' => ['bail', 'required'],
            'personnel_name' => ['bail', 'required'],
            'street' => ['bail', 'nullable'],
            'tin' => ['bail', 'nullable'],
            'payment_terms' => ['bail', 'required', new EnumValue(PaymentTerms::class)],
            'is_key_account' => ['bail', 'required']
        ];
    }

    public function messages()
    {
        return [
            'contact_number.digits_between' => 'Enter a valid contact number.',
            'tin.digits' => 'Enter a valid TIN.'
        ];
    }

    /**
     * Handle a failed validation attempt.
     *
     * @param  \Illuminate\Contracts\Validation\Validator  $validator
     * @return void
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    protected function failedValidation(Validator $validator)
    {
        $this->session()->keep(['from']);

        request()->session()->flash('from', $this->session()->get('from'));

        throw (new ValidationException($validator))
                    ->errorBag($this->errorBag)
                    ->redirectTo($this->getRedirectUrl());
    }
}

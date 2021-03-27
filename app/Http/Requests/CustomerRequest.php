<?php

namespace App\Http\Requests;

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
            'personnel_name' => ['bail', 'required'],
            'company' => ['bail', 'nullable'],
            'customer_category_id' => ['bail', 'nullable', 'exists:customer_categories,id'],
            'details' => ['bail', 'nullable'],
            'street' => ['bail', 'nullable'],
            'region' => ['bail', 'nullable'],
            'province' => ['bail', 'nullable'],
            'municipality' => ['bail', 'nullable'],
            'barangay' => ['bail', 'nullable'],
            'contact_number' => ['bail', 'nullable', 'numeric'],
            'email' => ['bail', 'nullable'],
            'tin' => ['bail', 'nullable'],
            'mode_of_payment' => ['bail', 'required'],
            'credit_limit' => ['bail', 'nullable', 'numeric'],
            'sub_inventory_id' => ['nullable', 'exists:sub_inventories,id']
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

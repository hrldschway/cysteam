<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CustomerRequest extends FormRequest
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
            'personnel_name' => ['required'],
            'company' => ['required'],
            'details' => ['nullable'],
            'address' => ['nullable'],
            'contact_number' => ['required', 'digits_between:11,13'],
            'email' => ['nullable'],
            'tin' => ['required', 'min:9', 'max:12'],
            'mode_of_payment' => ['required'],
            'credit_limit' => ['nullable', 'numeric'],
            'municipality_id' => ['nullable', 'exists:municipalities,id']
        ];
    }
}

<?php

namespace App\Http\Requests;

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
            'name' => ['required'],
            'email' => ['nullable'],
            'address' => ['nullable'],
            'contacts' => 'required|digits_between:11,13',
            'tin' => ['required', 'min:9', 'max:12'],
            'mode_of_payment' => ['required']
        ];
    }
}

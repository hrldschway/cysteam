<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class PurchaseRequestRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => ['bail', 'required'],
            'description' => ['bail', 'nullable'],
            'supplier_id' => ['bail', 'nullable', 'exists:suppliers,id']
        ];
    }

    /**
     * Display the response when validation fails instead of redirecting to home page.
     *
     * @throws new HttpResponseException
     */
    protected function failedValidation(Validator $validator) {
        if($this->is('api*')) {
            throw new HttpResponseException(response()->json($validator->errors(), 422));
        }
    }

}

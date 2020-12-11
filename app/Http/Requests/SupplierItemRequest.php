<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SupplierItemRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'medicine' => ['bail', 'required', 'exists:medicines,id'],
            'price' => ['bail', 'required', 'numeric'],
            'remarks' => ['bail', 'nullable']
        ];
    }
}

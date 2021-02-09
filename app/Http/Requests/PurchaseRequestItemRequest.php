<?php

namespace App\Http\Requests;

use App\Enums\PurchaseRequestItemState;
use App\Rules\ItemUnique;
use BenSampo\Enum\Rules\EnumValue;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Contracts\Validation\Validator;

class PurchaseRequestItemRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'quantity' => ['bail', 'required', 'numeric'],
            'price' => ['bail', 'required', 'numeric'],
            'item_id' => ['bail', 'required', 'exists:items,id', ($this->isMethod('post') ? new ItemUnique($this->route('purchaseRequest')) : null)],
            'supplier_id' => ['bail', 'required', 'exists:suppliers,id'],
            'discount_rate' => ['bail', 'required', 'numeric', 'min:0', 'max:100'],
            'discount' => ['bail', 'required', 'numeric'],
            'discounted_price' => ['bail', 'required', 'numeric'],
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

<?php

namespace App\Http\Requests;

use App\Enums\PurchaseRequestItemState;
use App\Rules\MedicineUnique;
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
            'medicine_id' => ['bail', 'required', 'exists:medicines,id', ($this->isMethod('post') ? new MedicineUnique($this->route('purchaseRequest')) : null)],
            'supplier_id' => ['bail', 'required', 'exists:suppliers,id']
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

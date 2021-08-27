<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BadOrderRequest extends FormRequest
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
          'cart_item_id' => ['bail', 'nullable', 'exists:cart_items,id'],
          'quantity' => ['bail', 'nullable'],
          'amount' => ['bail', 'nullable'],
          'customer_id' => ['bail', 'required', 'exists:customers,id'],
        ];
    }
}

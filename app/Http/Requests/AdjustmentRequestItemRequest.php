<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AdjustmentRequestItemRequest extends FormRequest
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
            'adjustment_request_id' => ['bail', 'required', 'exists:adjustment_requests,id'],
            'item_id' => ['bail', 'required', 'exists:items,id'],
            'item_type' => ['bail', 'required'],
            'price' => [
                'bail',
                'required',
                'numeric',
                'between:0,999999.99'
            ],
            'quantity' => [
                'bail',
                'required',
                'numeric',
                'between:0,999999.99'
            ],
            'amount' => [
                'bail',
                'required',
                'numeric',
                'between:0,999999.99'
            ],
            'description' => ['bail', 'required'], 
            'adjustment_state' => ['bail', 'nullable'],
            'is_returned' => ['bail', 'boolean', 'nullable']
        ];
    }
}

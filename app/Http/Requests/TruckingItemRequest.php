<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TruckingItemRequest extends FormRequest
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
            'trucking_id' => ['bail', 'required', 'exists:truckings,id'],
            'item_id' => ['bail', 'required', 'exists:items,id'],
            'quantity' => ['bail', 'required', 'numeric'],
            'price' => ['bail', 'required', 'numeric'],
        ];
    }
}

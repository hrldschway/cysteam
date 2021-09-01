<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DeliveryRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'customer_id' => ['bail', 'required', 'exists:customers,id'],
            'delivered_by' => ['bail', 'nullable', 'exists:users,id'],
            'delivered_at' => ['bail', 'required', 'date'],
            'contact_number' => ['bail', 'required', 'numeric'],
            'address' => ['bail', 'required'],
            'remarks' => ['bail', 'nullable'],
            'is_delivered' => ['bail', 'required'],
            'image' => ['bail', 'nullable', 'image'],
        ];
    }
}

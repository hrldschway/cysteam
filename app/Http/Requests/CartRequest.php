<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CartRequest extends FormRequest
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
            'si_number' => ['nullable', 'unique:carts,si_number'],
            'dr_number' => ['nullable', 'unique:carts,dr_number'],
            'driver_id' => ['nullable', 'exists:users,id'],
            'due_date_at' => ['nullable', 'date'],
            'salesman_id' => ['nullable', 'exists:users,id'],
            'receipt_date' => ['nullable', 'date'],
            'po_number' => ['nullable', 'unique:carts,dr_number'],
            'description' => ['nullable'],
            'ship_to' => ['nullable'],
        ];
    }
}

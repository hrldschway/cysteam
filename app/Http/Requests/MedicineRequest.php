<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MedicineRequest extends FormRequest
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
            'generic_name' => ['bail', 'required'],
            'effects' => ['bail', 'required'],
            'item_price' => ['bail', 'required', 'numeric'],
            'is_prescribed' => ['nullable'],
        ];
    }
}

<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ItemCounterpartRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'item_id' => ['bail', 'required', 'exists:items,id'],
            'counterpart_id' => ['bail', 'required', 'exists:items,id']
        ];
    }
}

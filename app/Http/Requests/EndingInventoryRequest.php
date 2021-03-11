<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EndingInventoryRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'requested_at' => ['required', 'date'],
            'description' => ['nullable'],
        ];
    }
}

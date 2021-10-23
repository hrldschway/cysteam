<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AppDiscountRequest extends FormRequest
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
            'name' => ['bail', 'required'],
            'discount' => ['bail', 'numeric', 'required'],
            'is_percentage' => ['bail', 'boolean', 'required'],
            'type' => ['bail', 'required']
        ];
    }
}

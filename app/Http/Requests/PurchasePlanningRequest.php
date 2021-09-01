<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PurchasePlanningRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'from_at' => ['bail', 'date','required'],
            'to_at' => ['bail', 'date', 'required', 'after_or_equal:from_at'],
            'description' => ['bail', 'required']
        ];
    }

    public function messages()
    {
        return [
            'to_at.after_or_equal' => 'The To Date must be a date after or equal to From Date.'
        ];
    }
}

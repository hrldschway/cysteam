<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PayrollRequest extends FormRequest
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
            'description' => ['bail', 'nullable'],
            'start_at' => ['bail', 'required', 'date'],
            'end_at' => ['bail', 'required', 'date', 'after_or_equal:start_at']
        ];
    }

    public function messages()
    {
        return [
            'end_at.after_or_equal' => 'The end date must be a date after or equal to start date.'
        ];
    }
}

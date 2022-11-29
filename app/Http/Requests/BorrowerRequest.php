<?php

namespace App\Http\Requests;

use BenSampo\Enum\Rules\EnumValue;
use Illuminate\Foundation\Http\FormRequest;

class BorrowerRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'customer_id' => ['required'],
            'mobile_number' => ['numeric', 'required'],
            'email' => ['nullable', 'email'],
            'date_of_birth' => ['date'],
            'landline_number' => ['numeric', 'nullable'],
            'working_status' => ['bail', 'required', new EnumValue(WorkingStatus::class)],
            'description' => ['nullable']
        ];
    }
}

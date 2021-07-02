<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VendorRequest extends FormRequest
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
            'tin' => ['bail', 'nullable', 'numeric', 'min:9', 'max:12'],
            'address' => ['bail', 'nullable'],
            'contact_number' => ['bail', 'nullable', 'numeric'],
            'is_atc' => ['bail', 'nullable', 'boolean'],
            'withholding_tax' => ['bail', 'nullable', 'numeric'],
            'vat_type' => ['bail', 'nullable'],
            'contact_person' => ['bail', 'nullable'],
            'contact_person_number' => ['bail', 'nullable', 'numeric'],
        ];
    }

    protected function getValidatorInstance() 
    {
        $validator = parent::getValidatorInstance();
        $validator->sometimes('withholding_tax', 'required', function($input) {
            return $input->is_atc == 1;
        });

        return $validator;
    }
}

<?php

namespace App\Http\Requests;

use App\Enums\DeductionType;
use BenSampo\Enum\Rules\EnumValue;
use Illuminate\Foundation\Http\FormRequest;

class DeductionRequest extends FormRequest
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
            'customer_id' => ['bail', 'required', 'exists:customers,id'],
            'deduction_type' => ['bail', 'required', new EnumValue(DeductionType::class)],
            'amount' => [
                'bail',
                'required',
                'numeric',
                'between:0,999999.99'
            ],
            'description' => ['bail', 'nullable']
        ];
    }

    protected function getValidatorInstance() 
    {
        $validator = parent::getValidatorInstance();
        $validator->sometimes('description', 'required', function($input) {
            return $input->deduction_type == DeductionType::OTHERS;
        });
        
        return $validator;
    }
}

<?php

namespace App\Http\Requests;

use App\Enums\ModeOfPayment;
use App\Enums\ProjectState;
use BenSampo\Enum\Rules\EnumValue;
use Illuminate\Foundation\Http\FormRequest;

class AgencyProjectRequest extends FormRequest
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
            'agency_id' => ['required', 'exists:agencies,id'],
            'name' => ['required'],
            'contact_person' => ['required'],
            'contact_number' => ['required', 'digits_between:11,13'],
            'estimated_budget' => ['required', 'numeric'],
            'mode_of_payment' => [
                'nullable',
                new EnumValue(ModeOfPayment::class)
            ],
            'state' => [
                'required',
                new EnumValue(ProjectState::class)
            ],
            'due_date' => ['required', 'date']
        ];
    }
}

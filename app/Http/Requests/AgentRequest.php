<?php

namespace App\Http\Requests;

use App\Enums\JobDescription;
use BenSampo\Enum\Rules\EnumValue;
use Illuminate\Foundation\Http\FormRequest;

class AgentRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'trucking_id' => ['bail', 'required', 'exists:truckings,id'],
            'employee_id' => ['bail', 'required', 'exists:employees,id'],
            'job_description' => [
                'bail',
                'required',
                new EnumValue(JobDescription::class)
                ]
        ];
    }
}

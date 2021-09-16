<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DateTimeRecordRequest extends FormRequest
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
        $validStartDate = object_get($this->payslip->dateTimeRecords()
            ->where('id', '!=', object_get($this->dateTimeRecord, 'id', null))
            ->latest()->first(), 'end_at', null);

        return [
            'payslip_id' => ['bail', 'required'],
            'start_at' => ['required', 'date_format:Y-m-d H:i:s', $validStartDate ? 'after_or_equal:' . $validStartDate : null],
            'end_at' => ['required', 'date_format:Y-m-d H:i:s', 'after_or_equal:start_at'],
            'remarks' => ['bail', 'nullable']
        ];
    }

    public function prepareForValidation() {
        $this->merge([
            'start_at' => date('Y-m-d H:i:s', strtotime($this->start_at)),
            'end_at' => date('Y-m-d H:i:s', strtotime($this->end_at))
        ]);
    }

    public function messages()
    {
        return [
            'end_at.after_or_equal' => 'The end date/time must be a date/time after or equal to start date.'
        ];
    }
}

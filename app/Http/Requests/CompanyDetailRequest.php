<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CompanyDetailRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'logo' => $this->route('type') == 'logo' ? ['bail', $this->isMethod('POST') ? 'required' : 'nullable', 'image'] : [],
            'address' => $this->route('type') == 'address' ? ['bail', 'required'] : [],
            'telephone-no' => $this->route('type') == 'telephone-no' ? ['bail', 'required'] : [],
            'mobile-no' => $this->route('type') == 'mobile-no' ? ['bail', 'required'] : [],
            'email' => $this->route('type') == 'email' ? ['bail', 'required', 'email'] : [],
            'prepared-by' => $this->route('type') == 'prepared-by' ? ['bail', 'required'] : [],
            'checked-by' => $this->route('type') == 'checked-by' ? ['bail', 'required'] : [],
            'requested-by' => $this->route('type') == 'requested-by' ? ['bail', 'required'] : [],
            'approved-by' => $this->route('type') == 'approved-by' ? ['bail', 'required'] : [],
            'sales-invoice-validity-in-number' => $this->route('type') == 'sales-invoice-validity-in-number' ? ['bail', 'required', 'numeric'] : [],
            'sales-invoice-validity-in-words' => $this->route('type') == 'sales-invoice-validity-in-words' ? ['bail', 'required', 'string'] : [],
        ];
    }
}

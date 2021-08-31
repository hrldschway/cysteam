<?php

namespace App\Http\Requests;

use App\Enums\ExpenseCategory;
use App\Enums\TypeOfExpense;
use BenSampo\Enum\Rules\EnumValue;
use Illuminate\Foundation\Http\FormRequest;

class ExpenseRequest extends FormRequest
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
            'employee_id' => ['nullable', 'exists:employees,id'],
            'supplier_id' => ['bail', $this->isMethod('post') ? ['required', 'exists:suppliers,id'] : 'nullable'],
            'reference' => ['required'],
            'particulars' => ['required'],
            'trucking_id' => ['bail', 'nullable', 'exists:truckings,id'],
            'expense_at' => ['bail', 'date', 'required'],
            'is_paid' => ['bail', 'nullable', 'boolean']
        ];
    }
}

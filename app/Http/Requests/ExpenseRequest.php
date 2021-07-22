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
            'employee_id' => ['required', 'exists:employees,id'],
            'type_of_expense' => ['bail', 'required', new EnumValue(TypeOfExpense::class)],
            'supplier_id' => ['bail', 'required', 'exists:suppliers,id'],
            'reference' => ['required'],
            'particulars' => ['required'],
            // 'payee' => ['required'],
            // 'amount' => ['required', 'numeric'],
            'trucking_id' => ['bail', 'nullable', 'exists:truckings,id'],
        ];
    }
}

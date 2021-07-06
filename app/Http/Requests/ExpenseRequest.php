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
            'user_id' => ['required', 'exists:users,id'],
            'particulars' => ['required'],
            'reference' => ['required'],
            // 'payee' => ['required'],
            'amount' => ['required', 'numeric'],
            'date_expense' => ['required', 'date'],
            'expense_category' => [
                'nullable', 
                new EnumValue(ExpenseCategory::class)
            ],
            'trucking_id' => ['bail', 'nullable', 'exists:truckings,id'],
            'type_of_expense' => ['bail', 'required', new EnumValue(TypeOfExpense::class)],
            'withholding_tax' => ['bail', 'nullable', 'numeric'],
            'tin_number' => ['bail', 'nullable', 'min:9', 'max:12'],
            'is_recurring' => ['bail', 'nullable', 'boolean'],
            'recurring_date' => ['bail', 'nullable'],
            'recurring_end_at' => ['bail', 'nullable', 'date'],
            'vendor_id' => ['bail', 'required', 'exists:vendors,id'],
            'chart_of_account_id' => ['bail', 'required', 'exists:chart_of_accounts,id']
        ];
    }

    protected function getValidatorInstance() 
    {
        $validator = parent::getValidatorInstance();
        $validator->sometimes('recurring_date', 'required', function($input) {
            return $input->is_recurring == 1;
        });

        return $validator;
    }
}

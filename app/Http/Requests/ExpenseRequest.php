<?php

namespace App\Http\Requests;

use App\Enums\ExpenseCategory;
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
            'payee' => ['required'],
            'amount' => ['required', 'numeric'],
            'date_expense' => ['required', 'date'],
            'expense_category' => [
                'required', 
                new EnumValue(ExpenseCategory::class)
            ],
            'trucking_id' => ['bail', 'nullable', 'exists:truckings,id']
        ];
    }
}

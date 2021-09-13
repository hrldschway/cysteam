<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PettyCashDisbursementRequest extends FormRequest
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
            'petty_cash_id' => ['bail', 'required', 'exists:petty_cashes,id'],
            'supplier_id' => ['bail', 'required', 'exists:suppliers,id'],
            'account_title_id' => ['bail', 'required', 'exists:account_titles,id'],
            'reference' => ['bail', 'nullable'],
            'particulars' => ['bail', 'required'],
            'amount' => ['bail', 'required', 'numeric', 'min:0.1']
        ];
    }
}

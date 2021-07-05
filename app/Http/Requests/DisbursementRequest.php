<?php

namespace App\Http\Requests;

use App\Enums\TransactionType;
use BenSampo\Enum\Rules\EnumValue;
use Illuminate\Foundation\Http\FormRequest;

class DisbursementRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'paticulars' => ['bail', 'required'],
            'amount' => ['bail', 'required'],
            'transaction' => ['bail', 'required', new EnumValue(TransactionType::class)]
        ];
    }
}

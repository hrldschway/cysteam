<?php

namespace App\Http\Requests;

use App\Enums\ModeOfPayment;
use App\Enums\Waybill;
use BenSampo\Enum\Rules\EnumValue;
use Illuminate\Foundation\Http\FormRequest;

class WaybillRequest extends FormRequest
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
            'image' => ['bail', 'nullable'],
            'transaction_number' => ['required'],
            'voy_no' => ['nullable'],
            'carrier' => ['required'],
            'shipper' => ['required'],
            'consignee' => ['required'],
            'origin' => [
                'required',
                new EnumValue(Waybill::class)
            ],
            'destination' => [
                'required',
                new EnumValue(Waybill::class)
            ],
            'mode_of_payment' => [
                'required',
                new EnumValue(ModeOfPayment::class)
            ],
            'shipped_date' => ['required', 'date'],
            'received_date' => ['required', 'date']
        ];
    }
}

<?php

namespace App\Imports;

use App\Enums\ModeOfPayment;
use App\Models\Customer;
use BenSampo\Enum\Rules\EnumValue;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class CustomersImport implements ToModel, WithHeadingRow, WithValidation
{
    use Importable;

    /**
     * Instantiate the Medicine model with the current row or excel file.
     *
     * @param  array  $row
     * @return \App\Models\Medicine  $medicine
     */
    public function model(array $row)
    {
        $customer = Customer::find($row['id']);

        return $customer ? $customer->fill($row) : new Customer($row);
    }

    /**
     * Get the validation rules that apply to the row.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            '*.id' => ['bail', 'nullable', 'exists:customers,id'],
            '*.company' => ['bail', 'required'],
            '*.personnel_name' => ['bail', 'required'],
            '*.details' => ['bail', 'required'],
            '*.address' => ['bail', 'required'],
            '*.contact_number' => ['bail', 'required'],
            '*.email' => ['bail', 'required', 'email'],
            '*.tin' => ['bail', 'nullable'],
            '*.mode_of_payment' => ['bail', 'required', new EnumValue(ModeOfPayment::class)],
            '*.credit_limit' => ['bail', 'nullable']
        ];
    }
}

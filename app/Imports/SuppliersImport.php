<?php

namespace App\Imports;


use App\Enums\ModeOfPayment;
use App\Models\Supplier;
use BenSampo\Enum\Rules\EnumValue;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class SuppliersImport implements ToModel, WithHeadingRow, WithValidation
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
        $supplier = Supplier::find($row['id']);

        return $supplier ? $supplier->fill($row) : new Supplier($row);
    }

    /**
     * Get the validation rules that apply to the row.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            '*.id' => ['bail', 'nullable', 'exists:suppliers,id'],
            '*.name' => ['bail', 'required'],
            '*.email' => ['bail', 'required', 'email'],
            '*.address' => ['bail', 'required'],
            '*.contacts' => ['bail', 'required'],
            '*.tin' => ['bail', 'nullable'],
            '*.mode_of_payment' => ['bail', 'required', new EnumValue(ModeOfPayment::class)],
        ];
    }
}

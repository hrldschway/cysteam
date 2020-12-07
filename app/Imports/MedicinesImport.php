<?php

namespace App\Imports;

use App\Enums\CostingMethod;
use App\Models\Medicine;
use BenSampo\Enum\Rules\EnumValue;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class MedicinesImport implements ToModel, WithHeadingRow, WithValidation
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
        $medicine = Medicine::find($row['id']);

        return $medicine ? $medicine->fill($row) : new Medicine($row);
    }

    /**
     * Get the validation rules that apply to the row.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            '*.id' => ['bail', 'nullable', 'exists:medicines,id'],
            '*.name' => ['bail', 'required'],
            '*.generic_name' => ['bail', 'required'],
            '*.effects' => ['bail', 'required'],
            '*.item_price' => ['bail', 'required', 'numeric'],
            '*.costing_method' => ['bail', 'required', new EnumValue(CostingMethod::class)],
            '*.is_prescribed' => ['bail', 'nullable'],
            '*.reorder_point' => ['bail', 'required', 'numeric']
        ];
    }
}

<?php

namespace App\Imports;

use App\Models\Medicine;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class MedicinesImport implements ToModel, WithHeadingRow
{
    /**
     * Instantiate the Medicine model with the current row or excel file.
     *
     * @param  array  $row
     * @return \App\Models\Medicine  $medicine
     */
    public function model(array $row)
    {
        $isMedicine = Medicine::where('id', $row['id'])->exists();

        if($isMedicine) {
            $medicine = Medicine::find($row['id']);
            return $medicine->fill($row);
        } else {
            return new Medicine($row);
        }
    }
}

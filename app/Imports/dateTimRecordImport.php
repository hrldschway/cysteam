<?php

namespace App\Imports;

use App\Models\DateTimeRecord;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class dateTimRecordImport implements ToModel, WithHeadingRow, WithValidation
{
    use Importable;
    /**
     * Instantiate the Item model with the current row or excel file.
     *
     * @param  array  $row
     * @return \App\Models\Item  $item
     */
    public function model(array $row)
    {
        $dateTimeRecord = DateTimeRecord::find($row['id']);

        return $dateTimeRecord ? $dateTimeRecord->fill($row) : new DateTimeRecord($row);
    }

    /**
     * Get the validation rules that apply to the row.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            '*.id' => ['nullable', 'exists:date_time_records,id'],
            '*.start_at' => ['date_format:Y-m-d H:i', 'required'],
            '*.end_at' => ['date_format:Y-m-d H:i', 'required', 'after_or_equal:start_at'],
            '*.date_at' => ['nullable'],
            '*.remarks' => ['nullable'],
        ];
    }
}

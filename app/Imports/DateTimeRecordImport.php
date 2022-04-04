<?php

namespace App\Imports;

use App\Models\DateTimeRecord;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class DateTimeRecordImport implements ToModel, WithHeadingRow, WithValidation
{
    use Importable;
    public $employeeId;

    public function __construct($employeeId)
    {
        $this->employeeId = $employeeId;
    }
    /**
     * Instantiate the Item model with the current row or excel file.
     *
     * @param  array  $row
     * @return \App\Models\Item  $item
     */
    public function model(array $row)
    {
        $dateTimeRecord = DateTimeRecord::find($row['id']);

        if (!$dateTimeRecord) $dateTimeRecord =  new DateTimeRecord($row);
        $dateTimeRecord->employee_id = $this->employeeId;
        $dateTimeRecord->save;

        return $dateTimeRecord;

        // return $dateTimeRecord ? $dateTimeRecord->fill($row) : new DateTimeRecord($row);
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

    public function messages()
    {
        return [
            'end_at.after_or_equal' => 'The end date must be a date after or equal to start date.'
        ];
    }
}

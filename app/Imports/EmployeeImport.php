<?php

namespace App\Imports;

use App\Models\Employee;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class EmployeeImport implements ToModel, WithHeadingRow, WithValidation
{
    use Importable;

    public function model(array $row)
    {
        $employee = Employee::find($row['id']);

        return $employee ? $employee->fill($row) : new Employee($row);
    }

    public function rules(): array
    {
        return [
            '*.id' => ['nullable', 'exists:employees,id'],
            '*.first_name' => ['required'],
            '*.middle_name' => ['nullable'],
            '*.last_name' => ['required'],
            '*.gender' => ['nullable'],
            '*.birthday' => ['nullable', 'date_format:Y-m-d'],
            '*.contact_number' => ['nullable', 'numeric'],
            '*.address' => ['nullable'],
        ];
    }
}

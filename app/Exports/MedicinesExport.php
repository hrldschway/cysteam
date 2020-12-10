<?php

namespace App\Exports;

use App\Models\Medicine;
use Illuminate\Contracts\Support\Responsable;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class MedicinesExport implements FromQuery, Responsable, WithHeadings, WithMapping
{
    use Exportable;

    /**
     * The name of file to be exported.
     *
     * @return string
     */
    private $fileName = 'medicines.xlsx';

    /**
     * Prepare the medicine model for querying.
     *
     * @return void
     */
    public function query()
    {
        return Medicine::query();
    }

    /**
     * Set the headings of excel file.
     *
     * @return array
     */
    public function headings(): array
    {
        return [
            'id',
            'brand',
            'name',
            'generic_name',
            'effects',
            'item_price',
            'costing_method',
            'is_prescribed',
            'reorder_point',
        ];
    }

    /**
     * @var \App\Models\Medicine $medicine
     *
     * @return array
     */
    public function map($medicine): array
    {
        return [
            $medicine->id,
            $medicine->brand->name,
            $medicine->name,
            $medicine->generic_name,
            $medicine->effects,
            $medicine->item_price,
            $medicine->costing_method,
            $medicine->is_prescribed ? '1' : '0',
            $medicine->reorder_point ? $medicine->reorder_point : '0',
        ];
    }
}

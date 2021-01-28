<?php

namespace App\Exports;

use App\Models\Item;
use Illuminate\Contracts\Support\Responsable;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ItemsExport implements FromQuery, Responsable, WithHeadings, WithMapping
{
    use Exportable;

    /**
     * The name of file to be exported.
     *
     * @return string
     */
    private $fileName = 'items.xlsx';

    /**
     * Prepare the item model for querying.
     *
     * @return void
     */
    public function query()
    {
        return Item::query();
    }

    /**
     * Set the headings of excel file.
     *
     * @return array
     */
    public function headings(): array
    {
        return [
            'ID',
            'Item Name',
            'Item Price',
            'Item Costing Method (FIFO/LIFO)',
            'Item Re-Order Point',
            'Category Name',
            'Section Name',
        ];
    }

    /**
     * @var \App\Models\Item $item
     *
     * @return array
     */
    public function map($item): array
    {
        return [
            $item->id,
            $item->name,
            $item->price,
            $item->costing_method,
            $item->reorder_point ? $item->reorder_point : '0',
            $item->category ? $item->category->name : '',
            $item->category ? $item->section->name : '',
        ];
    }
}

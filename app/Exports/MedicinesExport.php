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
     * @var \App\Models\Item $item
     *
     * @return array
     */
    public function map($item): array
    {
        return [
            $item->id,
            $item->brand->name,
            $item->name,
            $item->generic_name,
            $item->effects,
            $item->item_price,
            $item->costing_method,
            $item->is_prescribed ? '1' : '0',
            $item->reorder_point ? $item->reorder_point : '0',
        ];
    }
}

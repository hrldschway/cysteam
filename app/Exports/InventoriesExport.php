<?php

namespace App\Exports;

use App\Models\Inventory;
use Illuminate\Contracts\Support\Responsable;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class InventoriesExport implements FromQuery, Responsable, WithHeadings, WithMapping
{
    use Exportable;

    private $fileName = 'inventories.xlsx';

    public function query()
    {
        return Inventory::query();
    }

    public function headings(): array
    {
        return [
            'id',
            'Item Id',
            'Brand Name',
            'Cost',
            'Quantity',
            'Warehouse Name',
            'Purchase Date',
            'Lot Number',
            'Lot Expiration',
        ];
    }

    public function map($inventory): array
    {
        return [
            $inventory->id,
            $inventory->item ? $inventory->item->name : '',
            ($inventory->item && $inventory->item->brand) ? $inventory->item->brand->name : '',
            $inventory->purchase_price,
            $inventory->quantity,
            $inventory->warehouse ? $inventory->warehouse->name : '',
            $inventory->purchase_date ? date('m/d/Y', strtotime($inventory->purchase_date)) : null,
            $inventory->lot ? $item->lot->lot_number : '',
            $inventory->lot ? $item->lot->expiration_date : '',
        ];
    }
}

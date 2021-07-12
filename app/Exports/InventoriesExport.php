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

    private $fileName;

    public function __construct()
    {
        $this->fileName = $this->generateFileName();
    }

    private function generateFileName()
    {
        return '(' . date('F j, Y') . ') inventories.xlsx';
    }

    public function query()
    {
        return Inventory::select('inventories.*')
            ->join('items', 'items.id', '=', 'inventories.item_id')
            ->orderBy('items.name');
    }

    public function headings(): array
    {
        return [
            'ID',
            'Item',
            'Warehouse',
            'Purchase Price',
            'Quantity',
            'Purchase Date',
            'Lot Number',
            'Lot Expiration Date',
        ];
    }

    public function map($inventory): array
    {
        return [
            $inventory->id,
            $inventory->item ? $inventory->item->name_with_brand : null,
            $inventory->warehouse ? $inventory->warehouse->name : null,
            $inventory->purchase_price ? $inventory->purchase_price : '0',
            $inventory->quantity ? $inventory->quantity : '0',
            $inventory->purchase_date ? date('m/d/Y', strtotime($inventory->purchase_date)) : null,
            $inventory->lot ? $item->lot->lot_number : null,
            $inventory->lot ? date('m/d/Y', strtotime($item->lot->expiration_date)) : null,
        ];
    }
}

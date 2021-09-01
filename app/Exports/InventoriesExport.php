<?php

namespace App\Exports;

use App\Models\Inventory;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class InventoriesExport implements FromQuery, Responsable, WithHeadings, WithMapping, ShouldAutoSize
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
        return Inventory::select(DB::raw('items.id, inventories.item_id, SUM(quantity) as quantity'))
            ->join('items', 'items.id', '=', 'inventories.item_id')
            ->groupBy('items.id', 'inventories.item_id')
            ->orderBy('items.id');
    }

    public function headings(): array
    {
        return [
            'ID',
            'Item',
            'Quantity',
        ];
    }

    public function map($inventory): array
    {
        return [
            $inventory->id,
            $inventory->item ? $inventory->item->name_with_brand : null,
            $inventory->quantity ? $inventory->quantity : '0',
        ];
    }
}

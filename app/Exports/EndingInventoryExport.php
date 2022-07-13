<?php

namespace App\Exports;

use App\Models\EndingInventory;
use App\Models\ItemEndingInventory;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class EndingInventoryExport implements FromQuery, Responsable, ShouldAutoSize, WithHeadings, WithMapping
{
    use Exportable;

    private $endingInventory;

    public function __construct(EndingInventory $endingInventory)
    {
        $this->endingInventory = $endingInventory;
    }

    private $fileName = 'Ending_inventory.xlsx';

    public function query()
    {
        return ItemEndingInventory::query()->where('ending_inventory_id', $this->endingInventory->id)->orderBy('created_at');
    }

     /**
     * Set the headings of excel file.
     *
     * @return array
     */
    public function headings(): array
    {
        return [
            'ITEM',
            'BEGINNING INVENTORY',
            'PURCHASES',
            'SALES RETURN',
            'INVENTORY ADJUSTMENT',
            'ITEM SOLD',
            'ENDING INVENTORY',
            'COST PER UNIT',
            'COST OF SALES',
            'COST ENDING INVENTORY'
        ];
    }

    /**
     * @var \App\Models\Payable $payable
     *
     * @return array
     */
    public function map($itemEndingInventory): array
    {
        $brand = $itemEndingInventory->item->brand ? ' (' . $itemEndingInventory->item->brand->name . ')' : '';
        $item = $itemEndingInventory->item->name . $brand;

        return [
            $item,
            $itemEndingInventory->beginning_inventory ? $itemEndingInventory->beginning_inventory : '0',
            $itemEndingInventory->purchase ? $itemEndingInventory->purchase : '0',
            $itemEndingInventory->sales_return ? $itemEndingInventory->sales_return : '0',
            $itemEndingInventory->inventory_adjustment ? $itemEndingInventory->inventory_adjustment : '0',
            $itemEndingInventory->item_sold ? $itemEndingInventory->item_sold : '0',
            $itemEndingInventory->ending_inventory ? $itemEndingInventory->ending_inventory : '0',
            $itemEndingInventory->cost_per_unit ? $itemEndingInventory->cost_per_unit : '0',
            $itemEndingInventory->cost_of_sales ? $itemEndingInventory->cost_of_sales : '0',
            $itemEndingInventory->cost_ending_inventory ? $itemEndingInventory->cost_ending_inventory : '0',
        ];
    }
}

<?php

namespace App\Exports;

use App\Models\Trucking;
use App\Models\TruckingItem;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class TruckingEndingExport implements FromQuery, Responsable, WithMapping, WithHeadings, ShouldAutoSize
{
    use Exportable;

    private $trucking;

    public function __construct(Trucking $trucking)
    {
        $this->trucking = $trucking;
    }

     /**
     * The name of file to be exported.
     *
     * @return string
     */
    private $fileName = 'trucking_report.xlsx';

    public function query()
    {
        return TruckingItem::query()->where('trucking_id', $this->trucking->id)->orderBy('quantity');
    }

    /**
     * Set the headings of excel file.
     *
     * @return array
     */
    public function headings(): array
    {
        return [
            'Item',
            'Quantity',
            'Ending Inventory',
            'Quantity Sold',
            'Cart Quantity Sold',
            'Oversold',
            'Cost',
            'Amount Quantity Sold',
            'Amount Cart Quantity Sold',
            'Difference'
        ];
    }

    /**
     * @var \App\Models\TruckingItem $truckingItem
     *
     * @return array
     */
    public function map($truckingItem): array
    {
        $brand = $truckingItem->item->brand ? ' (' . $truckingItem->item->brand->name . ')' : '';
        $item = $truckingItem->item->name . $brand;

        return [
            $item,
            $truckingItem->quantity,
            $truckingItem->ending_inventory,
            $truckingItem->actual_quantity,
            $truckingItem->cart_sold_quantity,
            $truckingItem->oversold,
            $truckingItem->item->purchase_price * $truckingItem->quantity,
            $truckingItem->actual_quantity * $truckingItem->item->price_with_tax,
            $truckingItem->cart_sold_quantity * $truckingItem->item->price_with_tax,
            $truckingItem->difference
        ];
    }
}

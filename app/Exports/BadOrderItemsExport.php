<?php

namespace App\Exports;

use App\Models\BadOrderItem;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class BadOrderItemsExport implements FromQuery, Responsable, WithHeadings, WithMapping, ShouldAutoSize
{
    use Exportable;

    private $selectedSupplier;
   
    public function __construct(Request $request, $selectedSupplier = 'All')
    {
        $this->request = $request;
        $this->selectedSupplier = $selectedSupplier;
    }

    private $fileName = 'Bad_Order_items.xlsx';

    public function query()
    {
        $selectedSupplier = $this->request->selectedSupplier;

        return BadOrderItem::when($selectedSupplier != 'All', function ($query) use($selectedSupplier){
                $query->whereHas('item', function ($query) use($selectedSupplier){
                    $query->whereHas('supplierItems', function ($query) use($selectedSupplier){
                        $query->whereHas('supplier', function ($query) use($selectedSupplier){
                            $query->where('id', $selectedSupplier);
                        });
                    });
                });
            })->whereDate('created_at' , '>=', $this->request->start)
            ->whereDate('created_at' , '<=', $this->request->end)
            ->orderByDesc('created_at');
    }

    public function headings(): array
    {
        return [
            'Customer',
            'Item',
            'Quantity',
            'Price',
            'Amount'
        ];
    }

    public function map($badOrderItem): array
    {
        return [
            $badOrderItem->badOrder->customer->company,
            $badOrderItem->item->name,
            $badOrderItem->quantity,
            $badOrderItem->price_with_discount,
            $badOrderItem->amount,
        ];
    }
}

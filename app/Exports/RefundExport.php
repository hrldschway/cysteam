<?php

namespace App\Exports;

use App\Models\Refund;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class RefundExport implements FromQuery, Responsable, WithHeadings, WithMapping, ShouldAutoSize
{
    use Exportable;

    private Request $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    /**
     * The name of file to be exported.
     *
     * @return string
     */
    private $fileName = 'Refund.xlsx';

    public function query()
    {
        $filter = $this->request->filter;

        return Refund::when($this->request->filter == 'range', function ($query) {
            $query->whereDate('created_at', '>=' , $this->request->start)
                ->whereDate('created_at', '<=' , $this->request->end);
        })->when($this->request->filter == 'today', function ($query) {
            $query->whereDate('created_at', now());
        })
        ->orderByDesc('created_at');
    }

    /**
     * Set the headings of excel file.
     *
     * @return array
     */
    public function headings(): array
    {
        return [
            'Receipt Number',
            'Customer',
            'Item',
            'Quantity',
            'Amount',
            'Remarks'
        ];
    }

    /**
     * @var \App\Models\Refund $refund
     *
     * @return array
     */
    public function map($refund): array
    {
        return [
            $refund->cartItem->cart->reference_number,
            $refund->cartItem->cart->customer->company,
            $refund->cartItem->item->name,
            $refund->quantity,
            $refund->amount,
            $refund->remarks
        ];
    }
}

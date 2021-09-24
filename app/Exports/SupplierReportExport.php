<?php

namespace App\Exports;

use App\Models\ReceiptItem;
use Illuminate\Contracts\Support\Responsable;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SupplierReportExport implements FromQuery, Responsable, WithHeadings, WithMapping, ShouldAutoSize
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
    private $fileName = 'sales-report.xlsx';

    public function query()
    {
        return ReceiptItem::select('item_id')
                        ->selectRaw('sum(quantity * size_quantity) as quantity,sum(total_amount) as total_amount, sum(cost_of_sales) as cost_of_sales, sum(gross_profit) as gross_profit, sum(discount) as itemDiscount')
                        ->whereHas('item', function ($query) {
                            $query->whereHas('supplierItems', function ($query) {
                                $query->whereHas('supplier', function ($query) {
                                    $query->whereHas('user', function ($query) {
                                        $query->where('id', Auth::user()->id);
                                    });
                                });
                            });
                        })->whereHas('receipt', function ($query) {
                            $query->where('is_first_receipt', true);
                        })->when($this->request->filter == 'range', function ($query) {
                            $query->whereDate('created_at', '>=' , $this->request->start)
                            ->whereDate('created_at', '<=' , $this->request->end);
                        })->when($this->request->filter == 'today', function ($query) {
                            $query->whereDate('created_at', now());
                        })->groupBy('item_id')
                        ->orderByDesc('quantity');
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
            'Item Price',
            'Gross Amount',
            'Cost of Sales',
            'Discount',
            'Gross Profit',
            'Total Sales'
        ];
    }

    /**
     * @var \App\Models\CartItem $item
     *
     * @return array
     */
    public function map($item): array
    {
        return [
            $item->item->name,
            $item->quantity,
            $item->item->vatable_price,
            $item->item->vatable_price * $item->quantity,
            $item->cost_of_sales,
            $item->itemDiscount,
            $item->gross_profit,
            $item->total_amount
        ];
    }
}

<?php

namespace App\Exports;

use App\Models\CartItem;
use Illuminate\Contracts\Support\Responsable;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithDrawings;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing as WorksheetDrawing;

class SalesByItemExport implements FromQuery, Responsable, WithHeadings, WithMapping, ShouldAutoSize, WithDrawings, WithCustomStartCell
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
    private $fileName = 'sales-by-item.xlsx';

    /**
     * Prepare the supplier model for querying.
     *
     * @return void
     */
    public function query()
    {
        $selectedSalesperson = $this->request->selectedSalesperson;

        return CartItem::select('item_id')
                        ->selectRaw('sum(quantity) as quantity, sum(cost_of_sales) as cost_of_sales, sum(gross_profit) as gross_profit, sum(discount) as itemDiscount, avg(cost) as cost')
                        ->when($selectedSalesperson != 'All', function($query) use($selectedSalesperson) {
                            $query->whereHas('cart', function($query) use($selectedSalesperson) {
                                $query->whereHas('salesman', function($query) use($selectedSalesperson) {
                                        $query->where('name', $selectedSalesperson);
                                });
                            });
                        })
                        
                        ->when($this->request->filter == 'range', function ($query) {
                            $query->whereDate('receipt_date', '>=' , $this->request->start)
                            ->whereDate('receipt_date', '<=' , $this->request->end);
                        })->when($this->request->filter == 'today', function ($query) {
                            $query->whereDate('receipt_date', now());
                        })->groupBy('item_id')
                        ->orderByDesc('quantity');
    }

    public function drawings()
    {
        $drawing = new WorksheetDrawing();
        $drawing->setName('Logo');
        $drawing->setDescription('This is my logo');
        if (file_exists(public_path(env('COMPANY_LOGO')))) {
            $drawing->setPath( public_path(env('COMPANY_LOGO')) );
        } else {
            $drawing->setPath(public_path('/images/logo/SD/CYSTEAM-official.png'));
        }
        $drawing->setHeight(60);
        $drawing->setCoordinates('A2');

        return $drawing;
    }

    public function startCell(): string
    {
        return 'A5';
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
            'Item Cost',
            'Total Sales',
            'Cost of Sales',
            'Discount',
            'Gross Profit',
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
            $item->item ? $item->item->name : " ",
            $item->quantity,
            $item->item ? $item->item->vatable_price : " ",
            round($item->cost, 2),
            ($item->item ? $item->item->vatable_price : null) * $item->quantity,
            $item->cost_of_sales,
            $item->itemDiscount,
            $item->gross_profit
        ];
    }
}

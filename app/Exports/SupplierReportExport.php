<?php

namespace App\Exports;

use App\Models\ReceiptItem;
use Carbon\Carbon;
use Illuminate\Contracts\Support\Responsable;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithDrawings;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing as WorksheetDrawing;

class SupplierReportExport implements FromQuery, Responsable, WithHeadings, WithMapping, ShouldAutoSize, WithDrawings, WithCustomStartCell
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
        $start = now();
        $end = now();

        if (!$this->request->start && !$this->request->end) {
            $startDate = Carbon::parse($start)->format('Y-m-d');
            $endDate = Carbon::parse($end)->format('Y-m-d');
        }

        if ($this->request->start && $this->request->end) {
            $startDate = Carbon::createFromFormat('Y-m-d', $this->request->start);
            $endDate = Carbon::createFromFormat('Y-m-d', $this->request->end);
        }

        return ReceiptItem::select('item_id')
                        ->selectRaw("sum(size_quantity * quantity) as quantity, 
                            sum(cost_of_sales) as cost_of_sales, 
                            sum(gross_profit) as gross_profit, 
                            sum(discount) as item_discount,
                            sum(total_amount) as total_amount,
                            avg(price) as price")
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
                        })
                        ->whereDate('created_at', '>=', $startDate)
                        ->whereDate('created_at', '<=', $endDate)
                        ->groupBy('item_id')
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
        $drawing->setCoordinates('B2');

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
            'Gross Amount',
            'Discount',
            'Total Sales'
        ];
    }

    /**
     * @var \App\Models\ReceiptItem $item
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
            $item->item_discount,
            $item->total_amount
        ];
    }
}

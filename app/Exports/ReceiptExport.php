<?php

namespace App\Exports;

use App\Models\Cart;
use Illuminate\Contracts\Support\Responsable;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithDrawings;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing as WorksheetDrawing;

class ReceiptExport implements FromQuery, Responsable, WithHeadings, WithMapping, ShouldAutoSize, WithDrawings, WithCustomStartCell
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
    private $fileName = 'receipts.xlsx';

    /**
     * Prepare the supplier model for querying.
     *
     * @return void
     */
    public function query()
    {
        return Cart::when($this->request->receipt_type == 'si', function($query) {
                $query->whereNotNull('si_number');
            })->when($this->request->receipt_type == 'dr', function($query) {
                $query->whereNotNull('dr_number');
            })->when($this->request->filter == 'range', function ($query) {
                $query->whereDate('receipt_date', '>=' , $this->request->start)
                ->whereDate('receipt_date', '<=' , $this->request->end);
            })->when($this->request->filter == 'today', function ($query) {
                $query->whereDate('receipt_date', now());
            })->orderByDesc('receipt_date');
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
        $drawing->setCoordinates('C2');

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
            'Reference Number',
            'SI Number / DR Number',
            'Customer',
            'Extension Name',
            'Total Discounts',
            'Vatable Sales',
            'Total Sales',
            'Payment Type',
            'Receipt Date',
        ];
    }

    /**
     * @var \App\Models\Cart $cart
     *
     * @return array
     */
    public function map($cart): array
    {
        $total_discount = 0;

        $total_discount = $cart->total_item_discount + $cart->discount;

        return [
            $cart->reference_number,
            $cart->si_number ? $cart->si_number : $cart->dr_number,
            $cart->customer ? $cart->customer->company : " ",
            $cart->customer ? $cart->customer->extension_name : " ",
            $total_discount,
            $cart->vatable_sales,
            $cart->total_sales,
            $cart->payment_type,
            $cart->receipt_date ? date('m/d/Y', strtotime($cart->receipt_date )) : date('m/d/Y', strtotime($cart->created_at )),
        ];
    }
}

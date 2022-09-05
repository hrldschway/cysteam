<?php

namespace App\Exports;

use App\Enums\CartState;
use App\Models\Cart;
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

class TaxesExport implements FromQuery, Responsable, WithHeadings, WithMapping,ShouldAutoSize, WithDrawings, WithCustomStartCell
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
    private $fileName = 'taxes.xlsx';

    /**
     * Prepare the supplier model for querying.
     *
     * @return void
     */
    public function query()
    {
        return Cart::where('state', CartState::COMPLETED)
                    ->when($this->request->filter == 'range', function ($query) {
                        $query->whereDate('receipt_date', '>=' , $this->request->start)
                            ->whereDate('receipt_date', '<=' , $this->request->end);
                    })->when($this->request->filter == 'today', function ($query) {
                        $query->whereDate('receipt_date', now());
                    })->orderByDesc('id');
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
            'Receipt Number',
            'Customer',
            'Vatable Sales',
            'Vat Amount',
            'Date'
        ];
    }

    /**
     * @var \App\Models\Cart $cart
     *
     * @return array
     */
    public function map($cart): array
    {
        return [
            $cart->reference_number,
            $cart->customer ? $cart->customer->company : "",
            $cart->vatable_sales,
            $cart->vat_amount,
            $cart->created_at
        ];
    }
}

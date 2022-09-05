<?php

namespace App\Exports;

use App\Enums\CartState;
use App\Models\Cart;
use App\Models\Trucking;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithDrawings;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing as WorksheetDrawing;

class TruckingSalesDetailsReportExport implements FromQuery, Responsable, WithMapping, WithHeadings, ShouldAutoSize, WithDrawings, WithCustomStartCell
{
    use Exportable;

    private Request $request;
    private $trucking;

    public function __construct(Request $request, Trucking $trucking)
    {
        $this->request = $request;
        $this->trucking = $trucking;
    }

    /**
     * The name of file to be exported.
     *
     * @return string
     */
    private $fileName = 'trucking_sales.xlsx';

    /**
     * Prepare the supplier model for querying.
     *
     * @return void
     */
    public function query()
    {
        return Cart::query()->where('state', CartState::COMPLETED)
            ->whereHas('trucking', function ($query) {
                $query->where('trucking_id', $this->trucking->id);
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
            'Receipt No.',
            'SR/DR No.',
            'Customer',
            'Extension Name',
            'Total Sales',
            'Cost of Sales',
            'Discounts',
            'Gross Profit'
        ];
    }

    /**
     * @var \App\Models\Payable $payable
     *
     * @return array
     */
    public function map($cart): array
    {

        $discount = $cart->discount + $cart->total_item_discount;

        return [
            $cart->reference_number,
            $cart->si_number ? $cart->si_number : $cart->dr_number,
            $cart->customer ? $cart->customer->company : " ",
            $cart->customer ? $cart->customer->extension_name : " ",
            $cart->gross_amount,
            $cart->cost_of_sales,
            $discount,
            $cart->gross_profit
        ];
    }
}

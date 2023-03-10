<?php

namespace App\Exports;

use App\Enums\CartState;
use App\Models\Salesperson;
use Illuminate\Contracts\Support\Responsable;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithDrawings;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing as WorksheetDrawing;

class SalesBySalespersonExport implements FromCollection, Responsable, WithHeadings, WithMapping, ShouldAutoSize, WithDrawings, WithCustomStartCell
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
    private $fileName = 'sales-by-salesperson.xlsx';

    /**
     * Prepare the supplier model for querying.
     *
     * @return void
     */
    public function collection()
    {
        $salespersons = DB::table('salespersons')
            ->join('carts', 'salespersons.id', '=', 'carts.salesperson_id')
                ->select('salespersons.id', DB::raw(
                    'sum(carts.vatable_sales) as carts_vatable_sales,
                    sum(carts.vat_amount) as carts_vat_amount,
                    sum(carts.gross_profit) as carts_gross_profit,
                    sum(carts.cost_of_sales) as carts_cost_of_sales,
                    sum(carts.total_sales) as carts_total_sales,
                    count(distinct(salesperson_id)) as salespersonsCount'
                ))->groupBy('id');
                    

        $salespersons->when($this->request->filter == 'range', function ($query) {
            $query->whereDate('receipt_date', '>=' , $this->request->start)
                ->whereDate('receipt_date', '<=' , $this->request->end);
            })->when($this->request->filter == 'today', function ($query) {
                $query->whereDate('receipt_date', now());
            })->where('state', CartState::COMPLETED)->orderByDesc('total_sales');

        return $salespersons->get();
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
            'Salesperson',
            'Total Sales',
            'Cost Sales',
            'Gross Profit',
            'Vatable Sales',
            'Vat Amount',
        ];
    }

    /**
     * @var \App\Models\Salesperson $salesperson
     *
     * @return array
     */
    public function map($salesperson): array
    {
        $person = Salesperson::find($salesperson->id);

        return [
            $person->user->name,
            $salesperson->carts_total_sales,
            $salesperson->carts_cost_of_sales,
            $salesperson->carts_gross_profit,
            $salesperson->carts_vatable_sales,
            $salesperson->carts_vat_amount
        ];
    }
}

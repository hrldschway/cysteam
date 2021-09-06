<?php

namespace App\Exports;

use App\Models\User;
use Illuminate\Contracts\Support\Responsable;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class SalesBySalespersonExport implements FromQuery, Responsable, WithHeadings, WithMapping, ShouldAutoSize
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
    public function query()
    {
        return User::whereHas('sales', function ($query) {
                $query->when($this->request->filter == 'range', function ($query) {
                        $query->whereDate('receipt_date', '>=' , $this->request->start)
                                ->whereDate('receipt_date', '<=' , $this->request->end);
                    })->when($this->request->filter == 'today', function ($query) {
                        $query->whereDate('receipt_date', now());
                    })->orderByDesc('total_sales');
            });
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
     * @var \App\Models\User $user
     *
     * @return array
     */
    public function map($user): array
    {
        return [
            $user->name,
            $user->salesperson_total_sales,
            $user->salesperson_cost_of_sales,
            $user->salesperson_gross_profit,
            $user->salesperson_vatable_sales,
            $user->salesperson_vat_amount
        ];
    }
}

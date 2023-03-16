<?php

namespace App\Exports;

use App\Enums\CartState;
use Illuminate\Contracts\Support\Responsable;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithDrawings;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing as WorksheetDrawing;

class CustomersReportExport implements FromQuery, Responsable, WithHeadings, WithMapping, ShouldAutoSize, WithDrawings, WithCustomStartCell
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
    private $fileName = 'Customers-Report.xlsx';

    /**
     * Prepare the customer model for querying.
     *
     * @return void
     */
    public function query()
    {
        return DB::table('customers')
                    ->selectRaw('customers.id,
                        customers.company,
                        customers.personnel_name,
                        customers.extension_name,
                        sum(cart_items.total_amount) as total_gross_sales')
                    ->join('carts', 'carts.customer_id', '=', 'customers.id')
                    ->join('cart_items', 'cart_items.cart_id', '=', 'carts.id')
                    ->whereDate('carts.receipt_date', '>=', $this->request->start)
                    ->whereDate('carts.receipt_date', '<=', $this->request->end)
                    ->where('carts.state', CartState::COMPLETED)
                    ->when($this->request->supplierId != 'All', function ($query) {
                        $query->join('supplier_items', 'supplier_items.item_id', '=', 'cart_items.item_id')
                            ->where('supplier_items.supplier_id', $this->request->supplierId);
                    })->when($this->request->salesPersonId != 'All', function ($query) {
                        $query->join('users', 'users.id', '=', 'carts.salesperson_id')
                            ->where('users.id', $this->request->salesPersonId);
                    })->groupBy(
                        'customers.id',
                        'customers.company',
                        'customers.personnel_name',
                        'customers.extension_name'
                    )->orderBy('customers.company');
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
            'Company',
            'Personnel Name',
            'Extension Name',
            'Total Gross Sales',
        ];
    }

    /**
     * @var \App\Models\Customer $customer
     *
     * @return array
     */
    public function map($customer): array
    {
        return [
            $customer->company,
            $customer->personnel_name,
            $customer->extension_name,
            $customer->total_gross_sales
        ];
    }
}

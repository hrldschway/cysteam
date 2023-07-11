<?php

namespace App\Exports;

use App\Enums\CartState;
use App\Models\Customer;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithDrawings;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing as WorksheetDrawing;

class CustomerSalesReportExport implements FromQuery, Responsable, WithHeadings, WithMapping, WithColumnFormatting, ShouldAutoSize, WithDrawings, WithCustomStartCell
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
    private $fileName = 'Customers-Sales-Report.xlsx';

    /**
     * Prepare the customer model for querying.
     *
     * @return void
     */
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

        return Customer::selectRaw('customers.id, customers.name, 
                customers.contact_number, municipalities.name as municipality, customer_categories.category as category,
                sum(receipt_items.total_amount) as total_gross_sales')
            ->join('receipts', function ($query) {
                $query->on('receipts.customer_id', '=', 'customers.id')
                    ->where('is_first_receipt', true);
            })->leftJoin('municipalities', 'customers.municipality_id', 'municipalities.id')
            ->leftJoin('customer_categories', 'customers.customer_category_id', 'customer_categories.id')
            ->join('receipt_items', 'receipt_items.receipt_id', '=', 'receipts.id')
            ->join('supplier_items', 'supplier_items.item_id', '=', 'receipt_items.item_id')
            ->join('suppliers', 'suppliers.id' , '=', 'supplier_items.supplier_id')
			->join('users', 'users.id', '=', 'suppliers.user_id')
            ->where('users.id', Auth::user()->id)
            ->whereDate('receipts.created_at', '>=', $startDate)
            ->whereDate('receipts.created_at', '<=', $endDate)
            ->where('receipts.state', CartState::COMPLETED)
            ->groupBy('customers.id', 'customers.name', 'customers.contact_number', 'municipalities.name', 'customer_categories.category')
            ->orderByDesc('total_gross_sales');
    }

    public function columnFormats(): array
    {
        return [
            'E' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1
        ];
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
            'Name',
            'Contact Number',
            'Municipality',
            'Customer Category',
            'Total Sales',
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
            $customer->name,
            $customer->contact_number,
            $customer->municipality,
            $customer->category,
            round($customer->total_gross_sales, 2)
        ];
    }
}

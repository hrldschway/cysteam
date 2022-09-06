<?php

namespace App\Exports;

use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithDrawings;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing as WorksheetDrawing;

class SupplierAreaExport implements FromQuery, Responsable, ShouldAutoSize, WithMapping, WithHeadings, WithDrawings, WithCustomStartCell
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
    private $fileName = 'Supplier-Area-Report.xlsx';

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

        return DB::table('municipalities')
                        ->selectRaw('municipalities.id, municipalities.name, SUM(receipt_items.total_amount) as total_sales')
                        ->join('customers', 'customers.municipality_id', '=', 'municipalities.id')
                        ->join('receipts', 'receipts.customer_id', '=', 'customers.id')
                        ->join('receipt_items', 'receipt_items.receipt_id', '=', 'receipts.id')
                        ->join('supplier_items', 'supplier_items.item_id', '=', 'receipt_items.item_id')
                        ->join('suppliers', 'suppliers.id', '=', 'supplier_items.supplier_id')
                        ->join('users', 'users.id', '=', 'suppliers.user_id')
                        ->where('receipts.is_first_receipt', true)
                        ->where('users.id', Auth::user()->id)
                        ->whereDate('receipts.created_at', '>=', $startDate)
                        ->whereDate('receipts.created_at', '<=', $endDate)
                        ->groupBy('municipalities.id', 'municipalities.name')
                        ->orderBy('municipalities.name');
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
            'Municipality',
            'Total Sales',
        ];
    }

    /**
     * @var \App\Models\Municipality $municiplity
     *
     * @return array
     */
    public function map($municiplity): array
    {

        return [
            $municiplity->name,
            round($municiplity->total_sales, 2)
        ];
    }
}

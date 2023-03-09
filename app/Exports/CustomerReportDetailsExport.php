<?php

namespace App\Exports;

use App\Enums\CartState;
use App\Models\Customer;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithDrawings;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing as WorksheetDrawing;

class CustomerReportDetailsExport implements Responsable, FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithDrawings, WithCustomStartCell
{
    use Exportable;
    
    private Request $request;
    private Customer $customer;
    
    public function __construct(Request $request, Customer $customer)
    {
        $this->request = $request;
        $this->customer = $customer;
    }
    
    /**
     * The name of file to be exported.
     *
     * @return string
     */
    private $fileName = 'Customer-Report-Details.xlsx';

    /**
     * Prepare the item model for querying.
     *
     * @return void
     */
    public function query()
    {
        return DB::table('items')
            ->selectRaw('items.id,
                items.name,
                SUM(cart_items.quantity) as total_quantity,
                cart_items.price,
                SUM(cart_items.discount) as total_discount,
                SUM(cart_items.total_amount) as total_gross_sales')
            ->join('cart_items', 'cart_items.item_id', '=', 'items.id')
            ->join('carts', 'carts.id', '=', 'cart_items.cart_id')
            ->join('customers', 'customers.id', '=', 'carts.customer_id')
            ->where('customers.id', $this->customer->id)
            ->whereDate('carts.receipt_date', '>=', $this->request->start)
            ->whereDate('carts.receipt_date', '<=', $this->request->end)
            ->where('carts.state', CartState::COMPLETED)
            ->when($this->request->supplierId != 'All', function ($query) {
                $query->join('supplier_items', 'supplier_items.item_id', '=', 'items.id')
                    ->where('supplier_items.supplier_id', $this->request->supplierId);
            })->when($this->request->salesPersonId != 'All', function ($query) {
                    $query->join('users', 'users.id', '=', 'carts.salesman_id')
                        ->where('users.id', $this->request->salesPersonId);
            })->groupBy(
                'cart_items.price',
                'items.id',
                'items.name',
            )->orderBy('items.name');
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
            'Items',
            'Total Quantity',
            'Price',
            'Total Discount',
            'Total Sales',
        ];
    }

     /**
     * @var \App\Models\Item $item
     *
     * @return array
     */
    public function map($item): array
    {
        return [
            $item->name,
            round($item->total_quantity, 2),
            round(applyTax($item->price), 2),
            $item->total_discount,
            $item->total_gross_sales,
        ];
    }
}

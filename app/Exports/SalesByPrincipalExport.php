<?php

namespace App\Exports;

use App\Enums\CartItemState;
use App\Models\CartItem;
use App\Models\Supplier;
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

class SalesByPrincipalExport implements FromQuery, Responsable, WithHeadings, WithMapping, ShouldAutoSize, WithDrawings, WithCustomStartCell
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
    private $fileName = 'sales-by-principal.xlsx';

    /**
     * Prepare the supplier model for querying.
     *
     * @return void
     */
    public function query()
    {
        return Supplier::query()->whereHas('supplierItems')->orWhere('is_principal', true);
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
            'Principal',
            'Total Sales',
            'Cost of Sales',
            'Discount',
            'Gross Profit',
            'Vatable Sales',
            'Vat Amount'
        ];
    }

    /**
     * @var \App\Models\Supplier $supplier
     *
     * @return array
     */
    public function map($supplier): array
    {
        $itemIds = $supplier->supplierItems->pluck('item_id');
            
        if ($this->request->filter == "range") {
            $cartItems = CartItem::whereIn('item_id', $itemIds)->whereDate('receipt_date', '>=' , $this->request->start)
                ->whereDate('receipt_date', '<=' , $this->request->end)->where('state', CartItemState::COMPLETED)->get();
        } elseif ($this->request->filter == "today") {
            $cartItems = CartItem::whereIn('item_id', $itemIds)->whereDate('receipt_date', now())->where('state', CartItemState::COMPLETED)->get();
        } else {
            $cartItems = CartItem::whereIn('item_id', $itemIds)->where('state', CartItemState::COMPLETED)->get();
        }

        $totalSales = 0;
        foreach ($cartItems as $cartItem) {
            $itemPrice = $cartItem->item->price;
            $quantity = $cartItem->quantity;

            $totalSales += (round($itemPrice * 1.12, 2)) * $quantity;
        }

        $totalCostOfSales = $cartItems->sum('cost_of_sales');
        $totalDiscount = $cartItems->sum('discount');
        $totalGrossProfit = $cartItems->sum('gross_profit');
        $totalVatableSales = round(($totalSales - $totalDiscount) / 1.12, 2);
        $totalVatAmount = ($totalSales - $totalVatableSales) - $totalDiscount;

        return [
            $supplier->name,
            $totalSales,
            $totalCostOfSales,
            $totalDiscount,
            $totalGrossProfit,
            $totalVatableSales,
            $totalVatAmount
        ];
    }
}

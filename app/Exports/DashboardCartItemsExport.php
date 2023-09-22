<?php

namespace App\Exports;

use App\Models\CartItem;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class DashboardCartItemsExport implements FromQuery, Responsable, WithHeadings, WithMapping, ShouldAutoSize, WithColumnFormatting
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
    private $fileName = 'dashboard-cart-items.xlsx';

    /**
     * Prepare the borrower model for querying.
     *
     * @return void
     */
    public function query()
    {
        $query = CartItem::whereBetween('receipt_date', [$this->request->start, $this->request->end])
            ->when($this->request->selectedFilter, function ($query) {
                if ($this->request->selectedFilter == 'cost_greater_than_price') {
                    $query->whereColumn('cost', '>', 'price');
                } elseif ($this->request->selectedFilter == 'cost_equal_to_price') {
                    $query->whereColumn('cost', '=', 'price');
                } elseif ($this->request->selectedFilter == 'zero_cost') {
                    $query->where('cost', '=', 0);
                } elseif ($this->request->selectedFilter == 'zero_price') {
                    $query->where('price', '=', 0);
                }
            })
            ->orderByDesc('receipt_date');
            
        return $query;
    }

    public function columnFormats(): array
    {
        return [
            'C' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED2,
            'D' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED2,
            'E' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED2,
            'F' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED2,
            'G' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED2
        ];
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
            'Item',
            'Quantity',
            'Cost',
            'Unit Price',
            'Discount',
            'Amount',
            'Salesperson',
            'Date'
        ];
    }

    /**
     * @var \App\Models\Borrower $borrower
     *
     * @return array
     */
    public function map($cartItem): array
    {
        $salesperson = $cartItem->cart->salesperson ? $cartItem->cart->salesperson->user->name : null;


        return [
            $cartItem->cart->reference_number,
            $cartItem->item->name_with_brand,
            $cartItem->quantity,
            $cartItem->cost,
            $cartItem->price_with_tax,
            $cartItem->discount,
            $cartItem->total_amount,
            $salesperson,
            $cartItem->receipt_date

        ];
    }
}

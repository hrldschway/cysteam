<?php

namespace App\Exports;

use App\Models\CartItem;
use Illuminate\Contracts\Support\Responsable;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class SalesPerItemExport implements FromQuery, Responsable, WithMapping, WithHeadings, ShouldAutoSize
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
    private $fileName = 'sales-of-item-by-customer.xlsx';

    /**
     * Prepare the supplier model for querying.
     *
     * @return void
     */

    public function query()
    {
        return CartItem::with('item', 'cart', 'cart.customer')
        ->select('cart_items.*')
        ->join('carts', 'carts.id', '=', 'cart_items.cart_id')
        ->join('customers', 'customers.id', '=', 'carts.customer_id')
        ->where('cart_items.item_id', $this->request->item)
        ->when($this->request->filter == 'range', function ($query) {
            $query->whereDate('cart_items.receipt_date', '>=' , $this->request->start)
            ->whereDate('cart_items.receipt_date', '<=' , $this->request->end);
        })->when($this->request->filter == 'today', function ($query) {
            $query->whereDate('cart_items.receipt_date', now());
        })->orderByDesc('cart_items.quantity');

    }

    /**
     * Set the headings of excel file.
     *
     * @return array
     */
    public function headings(): array
    {
        return [
            'Item',
            'Receipt Number',
            'Customer',
            'Quantity',
            'Item Price',
            'Item Cost',
            'Total Sales',
            'Cost of Sale',
            'Discount',
            'Gross Profit',
        ];
    }

     /**
     * @var \App\Models\CartItem $item
     *
     * @return array
     */
    public function map($cartItem): array
    {
        return [
            $cartItem->item->name,
            $cartItem->cart->reference_number,
            $cartItem->cart->customer->name,
            $cartItem->quantity,
            $cartItem->price_with_tax,
            $cartItem->cost,
            $cartItem->gross_amount,
            $cartItem->cost_of_sales,
            $cartItem->discount,
            $cartItem->gross_profit,
        ];
    }
}

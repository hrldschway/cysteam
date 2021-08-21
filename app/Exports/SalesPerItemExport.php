<?php

namespace App\Exports;

use App\Models\CartItem;
use Illuminate\Contracts\Support\Responsable;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Illuminate\Http\Request;

class SalesPerItemExport implements FromQuery, Responsable, WithMapping, WithHeadings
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
        return CartItem::select('item_id', 'cart_id', 'cart.customer')
            ->select('cart_items.*')
            ->join('carts', 'carts.id', '=', 'cart_items.cart_id')
            ->join('customers', 'customers.id', '=', 'carts.customer_id')
            ->where('cart_items.item_id', 'item.id');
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
    public function map($item): array
    {
        return [
            $item->item->name,
            $item->quantity,
            $item->item->vatable_price,
            $item->item->vatable_price * $item->quantity,
            $item->cost_of_sales,
            $item->itemDiscount,
            $item->gross_profit
        ];
    }
}

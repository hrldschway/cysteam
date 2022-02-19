<?php

namespace App\Exports;

use App\Enums\CartState;
use App\Models\Customer;
use App\Models\Item;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;

class ItemCustomerPurchaseExport implements FromView
{
    use Exportable;

    public Item $item;

    private $fileName = 'item-customer-purchases.xlsx';

    public function __construct(Item $item)
    {
        $this->item = $item;
    }

    public function view(): View
    {
        $item = $this->item;
        $customers = Customer::whereHas('cartItems', function ($query) use ($item) {
            $query->where('item_id', $item->id)
                ->whereHas('cart', function ($query) {
                    $query->where('state', CartState::COMPLETED);
                    return filterByDateTime($query, 'receipt_date');
                });
        })->withSum(['cartItems' => function ($query) use($item) {
            $query->where('item_id', $item->id)
                ->whereHas('cart', function ($query) {
                    $query->where('state', CartState::COMPLETED);
                    return filterByDateTime($query, 'receipt_date');
                });
        }], 'quantity')->get();

        return view('export.item-customer-purchase', compact('item', 'customers'));
    }
}

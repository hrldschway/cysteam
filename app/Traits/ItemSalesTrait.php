<?php

namespace App\Traits;

use App\Enums\CartItemState;
use App\Models\ReceiptItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

trait ItemSalesTrait
{
    public function popularAndUnpopularItems(Request $request, $salespersonId = null, $supplierId = 'All')
    {
        $query = ReceiptItem::select('receipt_items.item_id', 'items.name', DB::raw('SUM(receipt_items.size_quantity * receipt_items.quantity) as quantity'))
        ->join('cart_items', 'cart_items.booking_item_id', '=', 'receipt_items.booking_item_id')
        ->join('items', 'items.id', 'receipt_items.item_id')
        ->join('carts', 'carts.id', 'cart_items.cart_id')
        ->when($salespersonId, function ($query) use ($salespersonId) {
            $query->where('carts.salesperson_id', $salespersonId);
        })
        ->where('receipt_items.state', 'Completed')
        ->whereExists(function ($query) {
            $query->select(DB::raw(1))
                  ->from('items')
                  ->whereRaw('receipt_items.item_id = items.id')
                  ->where('items.name', 'like', '%')
                  ->whereNull('items.deleted_at');
        })
        ->whereExists(function ($query) {
            $query->select(DB::raw(1))
                  ->from('receipts')
                  ->whereRaw('receipt_items.receipt_id = receipts.id')
                  ->where('is_first_receipt', 1);
        })
        ->whereBetween('receipt_items.receipt_date', [$request->start, $request->end])
        ->groupBy('receipt_items.item_id', 'items.name');

        return $query;
    }
}

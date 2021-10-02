<?php

namespace App\Traits;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Item;
use App\Models\Receipt;
use App\Models\ReceiptItem;
use Illuminate\Support\Facades\DB;

trait ItemCostTrait
{
    public function generateItemCost()
    {
        DB::transaction(function () {
            $this->receiptItems();
            $this->cartItems();
        });
    }

    public function receiptItems()
    {
        $receiptItems = ReceiptItem::where('cost', 0)->whereHas('item', function ($query) {
            $query->whereHas('inventories', function ($query) {
                $query->where('purchase_price', '!=', 0);
            });
        })->orderByDesc('id')->get();

        foreach ($receiptItems as $receiptItem) {
            $itemCost = $this->getItemCost($receiptItem->item);
            $quantity = $receiptItem->size_quantity * $receiptItem->quantity;

            $receiptItem->cost = $itemCost;
            $receiptItem->cost_of_sales = $itemCost * $quantity;
            $receiptItem->save();

            $receipt = Receipt::find($receiptItem->receipt->id);
            $receipt->cost_of_sales = $receipt->receiptItems->sum('cost_of_sales');
            $receipt->save();
        }
    }

    public function cartItems()
    {
        $cartItems = CartItem::where('cost', 0)->whereHas('item', function ($query) {
            $query->whereHas('inventories', function ($query) {
                $query->where('purchase_price', '!=', 0);
            });
        })->orderByDesc('id')->get();

        foreach ($cartItems as $cartItem) {
            $itemCost = $this->getItemCost($cartItem->item);
            $quantity = $cartItem->quantity;

            $cartItem->cost = $itemCost;
            $cartItem->cost_of_sales = $itemCost * $quantity;
            $cartItem->save();

            $cart = Cart::find($cartItem->cart->id);
            $cart->cost_of_sales = $cart->cartItems->sum('cost_of_sales');
            $cart->save();
        }
    }

    public function getItemCost(Item $item)
    {
        $itemCost = 0;

        if ($item->inventories->isNotEmpty()) {
            $inventory = $item->inventories()->where('purchase_price', '!=', 0)
                ->where('quantity', '>', 0)
                ->orderByDesc('id')->latest()->get()->first();
            
            if ($inventory) {
                $itemCost = $inventory->purchase_price;
            }
        }

        return $itemCost;
    }
}

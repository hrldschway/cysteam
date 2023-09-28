<?php

namespace App\Services;

use App\Enums\ItemHistoryType;
use App\Models\CartItem;
use App\Models\Inventory;
use App\Traits\CartItemUpdateCostTrait;
use Illuminate\Support\Facades\DB;

class CartItemService
{
    use CartItemUpdateCostTrait;

    protected function getUpdatedCartItemCost(CartItem $cartItem)
    {
        $updatedCartItemCost = (float) DB::table('item_histories')
            ->select('amount')
            ->where('item_id', $cartItem->item_id)
            ->where('type', ItemHistoryType::COST)
            ->latest()
            ->pluck('amount')
            ->first();
        if ($cartItemInventoryCost = (float) $cartItem->inventories()
            ->select('purchase_price')
            ->where('purchase_price', '>', 0)
            ->orderByDesc('inventories.created_at')
            ->pluck('purchase_price')
            ->first()) {
            $updatedCartItemCost = $cartItemInventoryCost;
        }
        if ($latestInventoryCost = (float) Inventory::select('purchase_price')
            ->where('item_id', $cartItem->item_id)
            ->where('purchase_price', '>', 0)
            ->latest()
            ->pluck('purchase_price')
            ->first()) {
            $updatedCartItemCost = $latestInventoryCost;
        }
        return $updatedCartItemCost;
    }

    public function updateCartItemCost(CartItem $cartItem)
    {
        $updatedCartItemCost = $this->getUpdatedCartItemCost($cartItem);
        $this->updateItemCost($updatedCartItemCost, $cartItem);
    }
}

<?php

namespace App\Traits;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Item;
use App\Models\ItemIngredient;
use App\Models\ModifierItem;
use App\Models\Receipt;
use App\Models\ReceiptItem;
use Illuminate\Support\Facades\DB;

trait ItemCostTrait
{
    use CartItemInventorable, FloatingInventoryTrait;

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

    public function getItemVariantCost(CartItem $cartItem, $itemId, $variantId)
    {
        $itemVariantCost = 0;

        $item = Item::find($itemId);

        if ($item->itemVariants->isEmpty()) {
            return $itemVariantCost;
        }

        $itemVariant = $item->itemVariants()->where('id', $variantId)->first();

        if ($itemVariant->cost != 0) {
            $itemVariantCost += $itemVariant->cost;

            return $itemVariantCost;
        }

        $itemIngredients = ItemIngredient::where('item_variant_id', $itemVariant->id)->get();

        if (!$itemIngredients) {
            return $itemVariantCost;
        }

        foreach ($itemIngredients as $itemIngredient) {
            $itemVariantCost += $itemIngredient->cost;
            
            if ($itemIngredient->cost == null) {
                $floatingInventoryQuantity = $itemIngredient->ingredient->total_inventory - $itemIngredient->quantity;
                dump('Inventory Quantity: ' . $itemIngredient->ingredient->total_inventory);
                dump('Item Ingredient: ' . $itemIngredient->ingredient);

                if($floatingInventoryQuantity < 0) {
                    dump('Floating Quantity: ' . $floatingInventoryQuantity);
                    $this->createFloatingInventory($cartItem, $itemIngredient->ingredient, $floatingInventoryQuantity);
                }

                $inventories = $this->getItemInventories($itemIngredient->ingredient);
                dd($inventories);

                $inventory = $inventories->first();
                $this->assignInventories($cartItem, $inventories, $itemIngredient->quantity, $itemIngredient->ingredient->id);

                if ($inventory) {
                    $itemVariantCost += $inventory->purchase_price * $itemIngredient->quantity;
                }
            }
        }

        return $itemVariantCost;
    }

    public function getModifierItemCost(CartItem $cartItem, ModifierItem $modifierItem)
    {
        $modifierItemCost = 0;

        $floatingInventoryQuantity = $modifierItem->item->total_inventory - $modifierItem->quantity;

        if($floatingInventoryQuantity < 0) {
            $this->createFloatingInventory($cartItem, $modifierItem->item, $floatingInventoryQuantity);
        }
        dump('Modifier Item: ' . $modifierItem->item);

        // if ($modifierItem->item->inventories->isNotEmpty()) {
            $inventories = $this->getItemInventories($modifierItem->item);
            $inventory = $inventories->first();
            $this->assignInventories($cartItem, $inventories, $modifierItem->quantity, $modifierItem->item->id);

            if ($inventory) {
                $modifierItemCost += $inventory->purchase_price * $modifierItem->quantity;
            }
        // }

        return $modifierItemCost;
    }
}

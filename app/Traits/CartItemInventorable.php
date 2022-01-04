<?php

namespace App\Traits;

use App\Enums\CostingMethod;
use App\Enums\GeneralInventoryType;
use App\Models\CartItem;
use App\Models\FloatingInventory;
use App\Models\Inventory;
use App\Models\Item;
use App\Models\ModifierItem;
use App\Models\Variant;

trait CartItemInventorable
{
    use GeneralInventorable;

    public function getItemInventories(Item $item)
    {
        switch ($item->costing_method) {
            case CostingMethod::FIFO:
                $inventories = $item->inventories->sortBy('purchase_date');
                break;
            case CostingMethod::LIFO:
                $inventories = $item->inventories->sortByDesc('purchase_date');
                break;
        }

        if ($inventories->sum('quantity') == 0) {
            return [
                'type' => 'error',
                'message' => $item->name_with_brand . ' is out of stock.',
            ];
        }

        return $inventories;
    }

    public function assignInventories(CartItem $cartItem, $inventories, $quantity, $itemId = null)
    {
        $totalQuantity = $quantity;
        foreach ($inventories as $inventory) {
            if(is_object($inventory) && get_class($inventory) === Inventory::class) {
                if ($inventory->quantity >= $quantity) {
                    $pivotQty = $quantity;
                    $removeQuantity = $inventory->quantity - $quantity;
                    $quantity = 0;
                } else {
                    $pivotQty = $inventory->quantity;
                    $removeQuantity = 0;
                    $quantity = $quantity - $inventory->quantity;
                }
    
                $pivotQty > 0 && $cartItem->inventories()->attach($inventory, ['item_id' => $itemId, 'quantity' => $pivotQty]);
                $inventory->quantity = $removeQuantity;
                $inventory->save();
    
                if ($quantity === 0) {
                    continue;
                }
            }
        }

        $this->generateGeneralInventory($cartItem, GeneralInventoryType::CREDIT, $totalQuantity, $itemId);
    }

    public function getCartItemCostOfSales(CartItem $cartItem)
    {
        $cartItemTotalInventoryCount = 0;
        $cartItemCostOfSales = 0;
        $cartItemCost = 0;

        foreach ($cartItem->inventories as $inventory) {
            $cartItemCostOfSales += ($inventory->pivot->quantity * $inventory->purchase_price);
            $cartItemTotalInventoryCount += $inventory->pivot->quantity;
        }

        if ($cartItemTotalInventoryCount > 0) {
            $cartItemCost = $cartItemCostOfSales / $cartItemTotalInventoryCount;
        }

        return [
            'cartItemCostOfSales' => $cartItemCostOfSales,
            'cartItemCost' => $cartItemCost,
        ];
    }

    public function assignCartItemInventories(CartItem $cartItem)
    {
        if ($cartItem->quantity <= 0) {
            return [
                'type' => 'error',
                'message' => $cartItem->item->name_with_brand . ' quantity is 0. Consider removing the item.',
            ];
        }

        if ($cartItem->item->is_promo) {
            foreach ($cartItem->item->promoItems as $promoItem) {
                $inventories = $this->getItemInventories($promoItem);
                $quantity = $promoItem->pivot->quantity * $cartItem->quantity;
                $this->assignInventories($cartItem, $inventories, $quantity, $promoItem->id);
            }
        } else {
            $inventories = $this->getItemInventories($cartItem->item);
            $this->assignInventories($cartItem, $inventories, $cartItem->quantity, $cartItem->item->id);
        }

        return $this->getCartItemCostOfSales($cartItem);
    }

    private function returnStocksToInventory(Inventory $inventory, $returnQuantity, $isReturned = true)
    {
        if (!$isReturned) {
            return;
        }
        $inventory->quantity = $inventory->quantity + $returnQuantity;
        $inventory->save();
    }

    public function adjustCartItemInventoryQuantity(CartItem $cartItem, Inventory $inventory, $totalReturnQuantity, $isReturned)
    {
        $inventoryQuantity = floatval($inventory->pivot->quantity);
        if ($inventoryQuantity >= $totalReturnQuantity) {
            $remainingQuantity = $inventoryQuantity - $totalReturnQuantity;

            if ($remainingQuantity > 0) {
                $cartItem->inventories()->updateExistingPivot(
                    $inventory->id,
                    ['item_id' => $inventory->item_id, 'quantity' => $remainingQuantity]
                );
            } else {
                $cartItem->inventories()->detach($inventory->id);
            }

            $this->returnStocksToInventory($inventory, $totalReturnQuantity, $isReturned);
            $totalReturnQuantity = 0;
        }

        if ($totalReturnQuantity > $inventoryQuantity) {
            $totalReturnQuantity -= $inventoryQuantity;
            $cartItem->inventories()->detach($inventory->id);

            $this->returnStocksToInventory($inventory, $inventoryQuantity, $isReturned);
        }

        return $totalReturnQuantity;
    }

    public function adjustCartItemInventories(CartItem $cartItem, $totalReturnQuantity = 0, $isReturned = true)
    {
        if (!$totalReturnQuantity) {
            return;
        }

        $cartItemReturnQuantity = $totalReturnQuantity;
        if ($cartItem->item->is_promo) {
            foreach ($cartItem->item->promoItems as $promoItem) {
                $totalPromoItemReturnQuantity = $cartItemReturnQuantity * $promoItem->pivot->quantity;
                $promoItemInventories = $cartItem->inventories()
                    ->where('cart_item_inventory.item_id', $promoItem->id)->get();

                foreach ($promoItemInventories as $promoItemInventory) {
                    $totalReturnQuantity = $this->adjustCartItemInventoryQuantity($cartItem, $promoItemInventory, $totalPromoItemReturnQuantity, $isReturned);
                    if (!$totalReturnQuantity) {
                        break;
                    }
                }
            }
        } else {
            foreach ($cartItem->inventories as $inventory) {
                $totalReturnQuantity = $this->adjustCartItemInventoryQuantity($cartItem, $inventory, $totalReturnQuantity, $isReturned);
                if (!$totalReturnQuantity) {
                    break;
                }
            }
        }

        $cartItem->quantity -= $cartItemReturnQuantity;
        $cartItem->save();
        $cartItem->refresh();
    }

    public function adjustCartItemVariantInventories(CartItem $cartItem, Variant $variant, $returnQuantity = 0, $isReturned = true)
    {
        if (!$returnQuantity) {
            return;
        }
        $itemVariant = $cartItem->item->itemVariants()->where('variant_id', $variant->id)->first();
        foreach ($itemVariant->itemIngredients as $itemIngredient) {
            $cartItemInventories = $cartItem->inventories()->where('inventories.item_id', $itemIngredient->id)
                ->whereNull('inventories.floating_inventory_id')->get();
            if ($cartItemInventories->isEmpty()) {
                $floatingInventory = FloatingInventory::where('cart_item_id', $cartItem->id)
                    ->where('item_id', $itemIngredient->ingredient_id)->first();
                if (!$floatingInventory) {
                    return response()->json(['error' => 'No floating inventory found for cart item.']);
                }

                $this->adjustFloatingInventory($floatingInventory, $returnQuantity, $itemIngredient->quantity);
            } else {
                $this->adjustItemVariantInventories($cartItem, $cartItemInventories, $returnQuantity, $itemIngredient->quantity, $isReturned);
            }
        }
    }

    public function adjustFloatingInventory(FloatingInventory $floatingInventory, $returnQuantity = 0, $unitQuantity = 0)
    {
        $totalReturnQuantity = ($returnQuantity * $unitQuantity);
        $floatingInventory->quantity -= $totalReturnQuantity;
        $floatingInventory->save();
        
        if ($floatingInventory->inventory) {
            $inventory = $floatingInventory->inventory;
            $inventory->quantity -= $totalReturnQuantity;
            $inventory->save();

            $this->generateGeneralInventory($floatingInventory, GeneralInventoryType::DEBIT, $totalReturnQuantity, $floatingInventory->inventory->item_id);
        }
    }

    public function adjustItemVariantInventories(CartItem $cartItem, $inventories, $returnQuantity = 0, $unitQuantity = 0, $isReturned = true)
    {
        $returnQuantity = ($returnQuantity * $unitQuantity);
        foreach ($inventories as $inventory) {
            $inventoryQuantity = floatval($inventory->pivot->quantity);
            if ($inventoryQuantity >= $returnQuantity) {
                $remainingQuantity = $inventoryQuantity - $returnQuantity;

                if ($remainingQuantity > 0) {
                    $cartItem->inventories()->where('inventories.item_id', $inventory->item_id)
                        ->updateExistingPivot(
                            $inventory->id,
                            ['item_id' => $inventory->item_id, 'quantity' => $remainingQuantity]
                        );
                } else {
                    $cartItem->inventories()->where('inventories.item_id', $inventory->item_id)
                        ->detach($inventory->id);
                }

                $this->returnStocksToInventory($inventory, $returnQuantity, $isReturned);
                $returnQuantity = 0;
            }

            if ($returnQuantity > $inventoryQuantity) {
                $returnQuantity -= $inventoryQuantity;
                $cartItem->inventories()->detach($inventory->id);

                $this->returnStocksToInventory($inventory, $inventoryQuantity, $isReturned);
            }

            return $returnQuantity;
        }
    }

    public function adjustModifierItem(CartItem $cartItem, ModifierItem $modifierItem, $returnQuantity, $isReturned)
    {
        if (!$isReturned) {
            return;
        }
        $cartItemInventories = $cartItem->inventories()->where('inventories.item_id', $modifierItem->item_id)
            ->whereNull('inventories.floating_inventory_id')->get();
        if ($cartItemInventories->isEmpty()) {
            $floatingInventory = FloatingInventory::where('cart_item_id', $cartItem->id)
                ->where('item_id', $modifierItem->item_id)->first();
            if (!$floatingInventory) {
                return response()->json(['error' => 'No floating inventory found for cart item.']);
            }
            $this->adjustFloatingInventory($floatingInventory, $returnQuantity, $modifierItem->quantity);
        } else {
            $this->adjustItemVariantInventories($cartItem, $cartItemInventories, $returnQuantity, $isReturned);
        }
        return true;
    }
}

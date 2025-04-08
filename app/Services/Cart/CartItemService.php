<?php

namespace App\Services\Cart;

use App\Enums\InventoryTransactionEnum;
use App\Enums\ItemType;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Size;
use App\Traits\CartItemInventorable;
use App\Traits\FloatingInventoryTrait;
use App\Traits\Models\InventoryTransactions;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Arr;

class CartItemService
{
  use CartItemInventorable, FloatingInventoryTrait, InventoryTransactions;

  /**
   * Create cart items from the provided data.
   *
   * @param array $items
   * @param Cart $cart
   * @return array
   */
  public function createItems(array $items, Cart $cart): array
  {
    $createdItems = [];

    foreach ($items as $item) {
      $cartItem = new CartItem();
      $cartItem->cart_id = $cart->id;
      $cartItem->item_id = Arr::get($item, 'id');
      $cartItem->quantity = Arr::get($item, 'quantity');
      $cartItem->price = Arr::get($item, 'gross_price');
      $cartItem->discount = Arr::get($item, 'discount', 0);
      $cartItem->cost_of_sales = Arr::get($item, 'cost_of_sales', 0);
      $cartItem->save();

      $this->checkInventory($cartItem);

      $cost = $this->getCartItemCostOfSales($cartItem);
      $cartItem->cost_of_sales = (float) $cost['cartItemCostOfSales'];
      $cartItem->cost = (float) $cost['cartItemCost'];
      $cartItem->gross_profit = ($cartItem->quantity  * Arr::get($item, 'gross_price', 0)) - $cartItem->cost_of_sales;
      $cartItem->save();

      $this->assignCartItemSizes($cartItem, Arr::get($item, 'sizes', []));

      $createdItems[] = $cartItem;
    }

    return $createdItems;
  }

  /**
   * Check and adjust inventory for the given cart item.
   *
   * @param CartItem $cartItem
   * @return void
   */
  protected function checkInventory(CartItem $cartItem)
  {
    if (
      $cartItem->item->item_type == ItemType::RENTAL
      || $cartItem->item->item_type == ItemType::SERVICES
    ) {
      return;
    }

    $floatingInventoryQuantity = $cartItem->item->total_inventory - $cartItem->quantity;
    if ($floatingInventoryQuantity < 0) {
      $this->createFloatingInventory(
        $cartItem,
        $cartItem->item,
        $floatingInventoryQuantity,
      );
    }

    $this->createInventoryTransaction(
      $cartItem,
      InventoryTransactionEnum::CREDIT(),
      $cartItem->quantity,
      $cartItem->item_id
    );

    $inventories = $this->getItemInventories($cartItem->item);
    $this->assignInventories($cartItem, $inventories, $cartItem->quantity, $cartItem->item->id);
  }

  public function getCartItemCostOfSales(CartItem $cartItem)
  {
    $inventoryData = $this->getInventoryData($cartItem->inventories);

    if ($inventoryData['totalCount'] === 0) {
      return [
        'cartItemCostOfSales' => 0,
        'cartItemCost' => 0,
      ];
    }

    return [
      'cartItemCostOfSales' => $inventoryData['costOfSales'],
      'cartItemCost' => $inventoryData['cost'] / $inventoryData['totalCount'],
    ];
  }

  /**
   * Helper method to calculate inventory cost of sales and total count.
   * 
   * @param \Illuminate\Database\Eloquent\Collection $inventories
   * @return array
   */
  private function getInventoryData(Collection $inventories)
  {
    $costOfSales = 0;
    $totalCount = 0;

    foreach ($inventories as $inventory) {
      $quantity = $inventory->pivot->quantity;
      $costOfSales += $quantity * $inventory->purchase_price;
      $totalCount += $quantity;
    }

    return [
      'costOfSales' => $costOfSales,
      'totalCount' => $totalCount,
      'cost' => $costOfSales,
    ];
  }

  /**
   * Assign sizes to the cart item.
   *
   * @param CartItem $cartItem
   * @param array $sizes
   * @return void
   */
  protected function assignCartItemSizes(CartItem $cartItem, array $sizes)
  {
    foreach ($sizes as $size) {
      if ($selectedSize = Size::find(Arr::get($size, 'id'))) {
        $cartItem->sizes()->attach($selectedSize, [
          'total' => (float) Arr::get($size, 'quantity', 0),
        ]);
      }
    }
  }
}

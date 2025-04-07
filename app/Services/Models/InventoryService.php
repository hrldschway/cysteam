<?php

namespace App\Services\Models;

use App\Models\Inventory;
use Illuminate\Support\Facades\DB;
use App\Enums\InventoryTransactionEnum;
use App\Traits\Models\InventoryTransactions;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;

class InventoryService
{
  use InventoryTransactions;

  public function createInventory(array $attributes): ?Inventory
  {
    return DB::transaction(function () use ($attributes) {
      $inventory = Inventory::create([
        'item_id' => Arr::get($attributes, 'item_id'),
        'purchase_price' => Arr::get($attributes, 'purchase_price', 0),
        'quantity' => Arr::get($attributes, 'quantity', 0),
        'warehouse_id' => Arr::get($attributes, 'warehouse_id'),
        'purchase_date' => $this->formatDate(Arr::get($attributes, 'purchase_date')),
        'lot_number' => Arr::get($attributes, 'lot_number'),
        'expiration_at' => $this->formatDate(Arr::get($attributes, 'expiration_at')),
        'user_id' => Arr::get($attributes, 'user_id'),
        'purchase_order_item_id' => Arr::get($attributes, 'purchase_order_item_id')
      ]);

      $this->createInventoryTransaction($inventory, InventoryTransactionEnum::DEBIT(), $attributes['quantity'], $inventory->item_id);
      $inventory->load('item');

      return $inventory;
    });
  }

  public function updateInventory(Inventory $inventory, array $attributes): ?Inventory
  {
    if ($inventory->cartItems()->exists()) {
      throw new \Exception('Cannot update inventory with cart items.');
    }

    return DB::transaction(function () use ($attributes, $inventory) {
      $previousQuantity = $inventory->quantity;

      $inventory->fill([
        'item_id' => Arr::get($attributes, 'item_id'),
        'purchase_price' => Arr::get($attributes, 'purchase_price', 0),
        'quantity' => Arr::get($attributes, 'quantity', 0),
        'warehouse_id' => Arr::get($attributes, 'warehouse_id'),
        'purchase_date' => $this->formatDate(Arr::get($attributes, 'purchase_date')),
        'lot_number' => Arr::get($attributes, 'lot_number'),
        'expiration_at' => $this->formatDate(Arr::get($attributes, 'expiration_at')),
        'user_id' => Arr::get($attributes, 'user_id'),
        'purchase_order_item_id' => Arr::get($attributes, 'purchase_order_item_id')
      ]);
      $inventory->save();

      if ($previousQuantity !== $inventory->quantity) {
        $inventoryTransactionType = $previousQuantity < $attributes['quantity']
          ? InventoryTransactionEnum::DEBIT()
          : InventoryTransactionEnum::CREDIT();

        $discrepancy = abs($previousQuantity - $attributes['quantity']);

        $this->updateInventoryTransaction($inventory, $inventoryTransactionType, $discrepancy, $inventory->item_id);
      }

      return $inventory;
    });
  }

  /**
   * Formats a date string to 'Y-m-d' format or returns null.
   *
   * @param string|null $date
   * @return string|null
   */
  private function formatDate(?string $date): ?string
  {
    return $date ? Carbon::parse($date)->format('Y-m-d') : null;
  }
}

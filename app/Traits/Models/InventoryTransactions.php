<?php

namespace App\Traits\Models;

use App\Enums\InventoryTransactionEnum;
use App\Models\Inventory;
use App\Models\InventoryCountDiscrepancy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

trait InventoryTransactions
{
  /**
   * Creates a new inventory transaction.
   *
   * @param Model $sourceModel
   * @param InventoryTransactionEnum $type
   * @param float $quantity
   * @param int $itemId
   */
  public function createInventoryTransaction(
    Model $sourceModel,
    InventoryTransactionEnum $type,
    float $quantity,
    $itemId
  ) {
    DB::transaction(function () use ($sourceModel, $type, $quantity, $itemId) {
      // Generate reference number
      $referenceNumber = $this->generateReferenceNumber($sourceModel);

      // Get stock before transaction
      $beforeStock = $itemId ? $this->getCurrentStock($itemId, $sourceModel) : 0;

      // Initialize an inventory transaction
      $inventoryTransaction = $this->initializeTransaction($sourceModel, $referenceNumber, $itemId);
      $inventoryTransaction->save();

      $this->setInventoryTransactionQuantity($inventoryTransaction, $type, $quantity, $beforeStock, $sourceModel);
    });
  }

  /**
   * Updates an existing inventory transaction or creates a new one.
   *
   * @param Model $sourceModel
   * @param InventoryTransactionEnum $type
   * @param float $quantity
   * @param int $itemId
   */
  public function updateInventoryTransaction(
    Model $sourceModel,
    InventoryTransactionEnum $type,
    float $quantity,
    $itemId
  ) {
    DB::transaction(function () use ($sourceModel, $type, $quantity, $itemId) {
      // Generate reference number
      $referenceNumber = $this->generateReferenceNumber($sourceModel);

      // Get stock before transaction
      $beforeStock = $itemId ? $this->getCurrentStock($itemId, $sourceModel) : 0;

      // Initialize an inventory transaction
      $inventoryTransaction = $this->initializeTransaction($sourceModel, $referenceNumber, $itemId);
      $inventoryTransaction->save();

      // Update transaction details
      $this->setInventoryTransactionQuantity($inventoryTransaction, $type, $quantity, $beforeStock, $sourceModel);
    });
  }

  /**
   * Generates a unique reference number based on the source model.
   *
   * @param Model $sourceModel
   * @return string
   */
  private function generateReferenceNumber(Model $sourceModel): string
  {
    return Str::upper(Str::substr(class_basename($sourceModel), 0, 3))
      . '-' . Str::padLeft($sourceModel->id, 10, '0');
  }

  /**
   * Retrieves the current stock level before the transaction.
   *
   * @param int $itemId
   * @param Model $sourceModel
   * @return float
   */
  private function getCurrentStock(int $itemId, Model $sourceModel): float
  {
    return (float) Inventory::where('item_id', $itemId)
      ->when(get_class($sourceModel) === Inventory::class, function ($query) use ($sourceModel) {
        $query->where('id', '!=', $sourceModel->id);
      })
      ->sum('quantity');
  }

  /**
   * Initializes or retrieves an existing inventory transaction record.
   *
   * @param Model $sourceModel
   * @param string $referenceNumber
   * @param int $itemId
   * @return Model
   */
  private function initializeTransaction(Model $sourceModel, string $referenceNumber, int $itemId)
  {
    return $sourceModel->inventoryTransactions()->create([
      'source_type' => get_class($sourceModel),
      'source_id'   => $sourceModel->id,
      'item_id'     => $itemId,
      'transaction_code' => Str::uuid()->toString(),
      'user_id'          => auth()->id() ?? 0,
      'date'             => now()->toDateString(),
      'reference_number' => $referenceNumber,
      'remarks'          => object_get($sourceModel, 'remarks', null),
    ]);
  }

  /**
   * Updates inventory transaction details based on debit or credit type.
   *
   * @param Model $transaction
   * @param InventoryTransactionEnum $type
   * @param float $quantity
   * @param float $beforeStock
   * @param Model $sourceModel
   */
  private function updateTransaction(
    Model $transaction,
    InventoryTransactionEnum $type,
    float $quantity,
    float $beforeStock,
    Model $sourceModel
  ) {
    $isDebit = $type === InventoryTransactionEnum::DEBIT();

    // Set debit/credit and update stock on hand
    $transaction->debit = $isDebit ? $quantity : null;
    $transaction->credit = !$isDebit ? $quantity : null;
    $transaction->stock_on_hand = $isDebit
      ? bcadd($beforeStock, $quantity, 2)
      : bcsub($beforeStock, $quantity, 2);

    // Special case: inventory count discrepancy adjustment
    if ($sourceModel instanceof InventoryCountDiscrepancy) {
      $adjustment = object_get($sourceModel, 'discrepancy', 0);
      $transaction->stock_on_hand = $beforeStock + ($isDebit ? $adjustment : -abs($adjustment));
    }
  }

  public function setInventoryTransactionQuantity(
    Model $inventoryTransaction,
    InventoryTransactionEnum $type,
    float $quantity,
    float $beforeStock
  ) {
    switch ($type) {
      case InventoryTransactionEnum::DEBIT():
        $inventoryTransaction->debit = $quantity;
        $inventoryTransaction->stock_on_hand = bcadd($beforeStock, $quantity, 2);
        if ($inventoryTransaction->source_type === InventoryCountDiscrepancy::class) {
          $inventoryTransaction->stock_on_hand = $beforeStock + object_get($inventoryTransaction->source, 'discrepancy', 0);
        }
        break;
      case InventoryTransactionEnum::CREDIT():
        $inventoryTransaction->credit = $quantity;
        $inventoryTransaction->stock_on_hand = bcsub($beforeStock, $quantity, 2);
        if ($inventoryTransaction->source_type === InventoryCountDiscrepancy::class) {
          $inventoryTransaction->stock_on_hand = $beforeStock - abs(object_get($inventoryTransaction->source, 'discrepancy', 0));
        }
        break;
    }
    $inventoryTransaction->save();
  }
}

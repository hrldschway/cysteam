<?php

namespace App\Traits;

use App\Enums\AdjustmentStateEnum;
use App\Enums\DocumentType;
use App\Enums\GeneralInventoryType;
use App\Models\AdjustmentRequest;
use App\Models\AdjustmentRequestItem;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Size;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

trait AdjustmentRequestable {
    use CartItemInventorable;
    use ItemAdjustmentTrait;
    use Receiptable;

    private function updateSizeAndGetQuantity(Model $transactionItem, Size $size, $deductedTotal = 0)
    {
        $transactionItemSize = $transactionItem->sizes()->where('sizes.id', $size->id)->first();

        $remainingPivotTotal = $transactionItemSize->pivot->total - $deductedTotal;

        $transactionItem->sizes()->updateExistingPivot($transactionItemSize->id, ['total' => $remainingPivotTotal]);

        if($remainingPivotTotal == 0) {
            $transactionItem->sizes()->detach($transactionItemSize);
        }
    }

    private function returnAdjustmentRequestItemAcquiredQuantity(Model $transactionItem, AdjustmentRequestItem $adjustmentRequestItem)
    {
        $totalReturnQuantity = $adjustmentRequestItem->acquired_quantity;
        $removeTransactionItemQuantity = $totalReturnQuantity;

        if(get_class($transactionItem) === CartItem::class) {
            $this->adjustCartItemInventories($transactionItem, $totalReturnQuantity, $adjustmentRequestItem->is_returned);
            if($adjustmentRequestItem->is_returned) {
                if($transactionItem->item->is_promo) {
                    foreach($transactionItem->item->promoItems as $promoItem) {
                        $totalQuantity = $promoItem->pivot->quantity * $totalReturnQuantity;
                        $this->generateGeneralInventory($adjustmentRequestItem, GeneralInventoryType::DEBIT, $totalQuantity, $promoItem->id);
                    }
                } else {
                    $this->generateGeneralInventory($adjustmentRequestItem, GeneralInventoryType::DEBIT, $totalReturnQuantity, $transactionItem->item->id);
                }
            }
        } else {
            foreach($transactionItem->inventories as $inventory) {
                $inventoryQuantity = $inventory->pivot->quantity;
                if($inventoryQuantity >= $totalReturnQuantity) {
                    $remainingQuantity = $inventoryQuantity - $totalReturnQuantity;
                    if($remainingQuantity > 0) {
                        $transactionItem->inventories()->updateExistingPivot($inventory->id, ['quantity' => $remainingQuantity]);
                    } else {
                        $transactionItem->inventories()->detach($inventory->id);
                    }
                    $this->returnStocksToInventory($inventory, $totalReturnQuantity, $adjustmentRequestItem->is_returned);
                    $totalReturnQuantity = 0;
                }
    
                if ($totalReturnQuantity > $inventoryQuantity) {
                    $totalReturnQuantity -= $inventoryQuantity;
                    $transactionItem->inventories()->detach($inventory->id);
                    $this->returnStocksToInventory($inventory, $inventoryQuantity, $adjustmentRequestItem->is_returned);
                }
    
                if (!$totalReturnQuantity) {
                    $transactionItem->quantity -= $removeTransactionItemQuantity;
                    $transactionItem->save();
                    $transactionItem->refresh();
                    break;
                }
            }
        }
    }

    private function adjustTransactionItem(Model $transactionItem, AdjustmentRequestItem $adjustmentRequestItem)
    {
        foreach($adjustmentRequestItem->sizes as $size) {
            $this->updateSizeAndGetQuantity($transactionItem, $size, $size->pivot->total);
        }

        $this->returnAdjustmentRequestItemAcquiredQuantity($transactionItem, $adjustmentRequestItem);
    }

    private function processBadOrders($badOrders)
    {
        foreach($badOrders as $badOrder) {
            $transactionItem = $badOrder->item;
            $this->adjustTransactionItem($transactionItem, $badOrder);
        }
    }

    private function changeTransactionItemPrice(AdjustmentRequestItem $adjustmentRequestItem)
    {
        $transactionItem = $adjustmentRequestItem->item;
        $vatAmount = getVatAmount($adjustmentRequestItem->price);
        $transactionItem->price = $adjustmentRequestItem->price - $vatAmount;
        $transactionItem->save();
        $transactionItem->refresh();
    }

    private function processAdjustmentPrices($adjustmentPrices) {
        foreach($adjustmentPrices as $adjustmentPrice) {
            $this->changeTransactionItemPrice($adjustmentPrice);
        }
    }

    public function processAdjustmentRequestItems(AdjustmentRequest $adjustmentRequest)
    {
        $adjustmentPrices = $adjustmentRequest->adjustmentRequestItems()
            ->where('adjustment_state', AdjustmentStateEnum::ADJUSTMENT_PRICE)->get();

        if($adjustmentPrices->isNotEmpty()) {
            $this->processAdjustmentPrices($adjustmentPrices);
        }

        $badOrders = $adjustmentRequest->adjustmentRequestItems()
            ->where('adjustment_state', AdjustmentStateEnum::BAD_ORDER)->get();

        if($badOrders->isNotEmpty()) {
            $this->processBadOrders($badOrders);
        }
    }

    public function generateTransactionItemAdjustmentRequest(AdjustmentRequest $adjustmentRequest)
    {
        try {
            DB::beginTransaction();
            $adjustment = $adjustmentRequest->adjustment;
            $transaction = $adjustment->transaction;
            $partner = $adjustment->partner;
            switch ($adjustmentRequest->document_type) {
                case DocumentType::CREDIT:
                    $this->processAdjustmentRequestItems($adjustmentRequest);
                    break;
                
                case DocumentType::DEBIT:
                    $this->processAdjustmentRequestItems($adjustmentRequest);
                    break;
            }
            $adjustmentRequest->is_done = true;
            $adjustmentRequest->save();

            // Generate Receipt
            if($transaction && get_class($transaction) == Cart::class) {
                $this->recalculateSales($transaction);
                $this->generateReceipt($transaction, false, $adjustmentRequest);
                $adjustment->latest_amount = $adjustmentRequest->receipt->total_sales;
                $adjustment->save();
            }
            // Add to Wallet the amount difference.

            
            // Add to Receivable.

            DB::commit();
        } catch(\Throwable $th) {
            DB::rollBack();
            throw $th;
        }
    }
}
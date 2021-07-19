<?php

namespace App\Traits;

use App\Enums\DocumentType;
use App\Enums\AdjustmentStateEnum;
use App\Enums\UnitOfMeasurement;
use App\Models\Adjustment;
use App\Models\AdjustmentRequest;
use App\Models\AdjustmentRequestItem;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\PurchaseOrderItem;
use BenSampo\Enum\Exceptions\InvalidEnumMemberException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Helpers\AttributeAccessorHelper as AttributeAccessor;

trait AdjustmentRequestItemable
{
    private function checkTransactionItemAvailability(Adjustment $adjustment, AdjustmentRequest $adjustmentRequest, $adjustmentState, $selectedItem) {
        $remainingTransactionItems = $this->getAvailableTransactionItems($adjustment, $adjustmentRequest, $adjustmentState);

        return $remainingTransactionItems->contains($selectedItem);
    }
    
    private function getAvailableTransactionItems(Adjustment $adjustment, AdjustmentRequest $adjustmentRequest)
    {
        $transaction = $adjustment->transaction;

        switch (get_class($transaction)) {
            case Cart::class:
                $transactionItems = $transaction->cartItems()->pluck('id');
                $usedTransactionItems = $adjustmentRequest->adjustmentRequestItems()->pluck('item_id');
                $availableTransactionItems = CartItem::whereIn('id', $transactionItems->diff($usedTransactionItems))->pluck('item_id');
                break;

            case PurchaseOrder::class:
                $transactionItems = $transaction->purchaseOrderItems()->pluck('id');
                $usedTransactionItems = $adjustmentRequest->adjustmentRequestItems()->pluck('item_id');
                $availableTransactionItems = PurchaseOrderItem::whereIn('id', $transactionItems->diff($usedTransactionItems))->pluck('item_id');
                break;
        }

        return $availableTransactionItems;
    }

    private function getLatestAdjustmentRequestItem(Adjustment $adjustment, $itemId)
    {
        $latestAdjustmentRequest = $adjustment->adjustmentRequests()
            ->where('is_done', true)
            ->whereHas('adjustmentRequestItems', function($query) use($itemId) {
                $query->whereHas('item', function($query) use($itemId) {
                        $query->where('item_id', $itemId);
                    })->where('adjustment_state', 'Adjustment Price');
            })->latest()->first();

        $latestAdjustmentRequestItem = $latestAdjustmentRequest 
            ? $latestAdjustmentRequest->adjustmentRequestItems()
                ->whereHas('item', function($query) use($itemId) {
                    $query->where('item_id', $itemId);
                })->where('adjustment_state', 'Adjustment Price')
                ->latest()->first()
            : null;

        return $latestAdjustmentRequestItem;
    }

    private function getAdjustmentTransactionItem(Adjustment $adjustment, $itemId)
    {
        switch ($adjustment->transaction_type) {
            case Cart::class:
                $cart = $adjustment->transaction;
                return $cart->cartItems()->where('item_id', $itemId)->first();
                break;

            case PurchaseOrder::class:
                // Get the purchase order.
                // Get the purchase order item with the specified Item.
                // Return the purchase order item final price.
                return 0;
                break;
        }
    }

    private function getAdjustmentTransactionPrice(Adjustment $adjustment, $itemId)
    {
        $transactionItem = $this->getAdjustmentTransactionItem($adjustment, $itemId);

        switch ($adjustment->transaction_type) {
            case Cart::class:
                $price = object_get($transactionItem, 'unit_price_with_discount', 0);
                break;

            case PurchaseOrder::class:
                $price = object_get($transactionItem, 'price', 0);
                break;
        }

        return $price;
    }

    private function getItemPrice(Adjustment $adjustment, $itemId)
    {
        $latestAdjustmentRequestItem = $this->getLatestAdjustmentRequestItem($adjustment, $itemId);

        $transactionItem = $this->getAdjustmentTransactionPrice($adjustment, $itemId);

        $itemPrice = $latestAdjustmentRequestItem
            ? object_get($latestAdjustmentRequestItem, 'price', 0)
            : $transactionItem;

        return round($itemPrice, 3);
    }
    
    private function getItemQuantity(Adjustment $adjustment, AdjustmentRequest $adjustmentRequest, $itemId, $adjustmentState)
    {
        if (!AdjustmentStateEnum::hasValue($adjustmentState)) {
            throw new InvalidEnumMemberException($adjustmentState, new AdjustmentStateEnum($adjustmentState));
        }

        $transactionItem = $this->getAdjustmentTransactionItem($adjustment, $itemId);

        $quantity = 0;
        $transactionItemQuantity = 0;

        switch ($adjustmentRequest->document_type) {
            case DocumentType::CREDIT:
                $adjustment->transaction_type == Cart::class 
                    ? $transactionItemQuantity = abs(object_get($transactionItem, 'quantity', 0) - $adjustment->acquired_quantity)
                    : null;

                $adjustmentState == AdjustmentStateEnum::ADJUSTMENT_PRICE
                    ? $quantity = abs(object_get($transactionItem, 'quantity', 0) - $adjustment->acquired_quantity)
                    : null;
                break;

            case DocumentType::DEBIT:
                $adjustment->transaction_type == Cart::class 
                    ? $transactionItemQuantity = object_get($transactionItem, 'quantity', 0)
                    : null;

                $quantity = abs($transactionItemQuantity - $adjustment->acquired_quantity);
                $transactionItemQuantity = $quantity;
                break;
        }

        return ['quantity' => $quantity, 'transactionItemQuantity' => $transactionItemQuantity];
    }

    private function getAmount(Request $request, Adjustment $adjustment) {
        $amount = 0;
        $amountDifference = 0;
        $price = 0;
        $itemPrice = $this->getItemPrice($adjustment, $request->item_id);

        switch ($request->adjustment_state) {
            case AdjustmentStateEnum::ADJUSTMENT_PRICE:
                $price = $request->price;
                $amount = $request->price * $request->quantity;
                $amountDifference = abs(($request->quantity * $itemPrice) - $amount);
                break;

            case AdjustmentStateEnum::BAD_ORDER:
                $price = $itemPrice;
                $amount = $itemPrice * $request->quantity;
                $amountDifference = $amount;
                break;
        }

        return [
            'amount' => $amount,
            'amountDifference' => $amountDifference,
            'price' => $price,
        ];
    }

    private function getTransactionItemSizes(Model $transactionItem, $default = false)
    {
        $sizes = [];
        foreach($transactionItem->sizes as $size) {
            $sizes[$size->id] = [
                'id' => $size->id,
                'name' => $size->name,
                'unit_of_measurement' => $size->unit_of_measurement,
                'quantity' => $size->quantity,
                'total' => !$default ? $size->pivot->total : 0,
                'total_quantity' => !$default ? $size->total_quantity : 0,
                'acquired_quantity' => 0,
            ];
        }

        if($transactionItem->quantity_by_piece) {
            $sizes['piece'] = [
                'id' => 'piece',
                'name' => 'Piece',
                'unit_of_measurement' => UnitOfMeasurement::PIECE,
                'quantity' => 1,
                'total' => !$default ? $transactionItem->quantity_by_piece : 0,
                'total_quantity' => !$default ? $transactionItem->quantity_by_piece : 0,
                'acquired_quantity' => 0,
            ];
        }
        return $sizes;
    }

    private function getTransactionItemAdjustmentSizes(Adjustment $adjustment, $itemId)
    {
        $transactionItem = $this->getAdjustmentTransactionItem($adjustment, $itemId);

        $transactionItemSizes = $this->getTransactionItemSizes($transactionItem);

        $adjustmentRequestItems = $adjustment->adjustmentRequestItems()
            ->where('item_id', $transactionItem->id)->get();

        foreach($adjustmentRequestItems as $adjustmentRequestItem) {
            $totalQuantity = 0;
            $acquiredQuantity = 0;
            foreach($adjustmentRequestItem->sizes as $size) {
                $transactionItemSizes[$size->id]['total'] -= $size->pivot->total;
                $transactionItemSizes[$size->id]['total_quantity'] -= $size->total_quantity;
                $totalQuantity += $size->total_quantity;
                $acquiredQuantity += $size->pivot->acquired_quantity;
            }
            $remainingQuantity = $totalQuantity - $acquiredQuantity;
            if($adjustmentRequestItem->quantity_by_piece) {
                $initialPcs = $transactionItemSizes['piece']['total'];
                $transactionItemSizes['piece']['total'] = ($initialPcs + $remainingQuantity)
                    - $adjustmentRequestItem->quantity_by_piece;
                $transactionItemSizes['piece']['total_quantity'] = ($initialPcs + $remainingQuantity)
                    - $adjustmentRequestItem->quantity_by_piece;
            }
        }

        return $transactionItemSizes;
    }
    
    private function getAdjustmentTransactionItemSizes(Adjustment $adjustment, $itemId)
    {
        $transactionItem = $this->getAdjustmentTransactionItem($adjustment, $itemId);

        $sizes = collect();

        if($transactionItem) {
            foreach($transactionItem->sizes as $size) {
                $sizes[$size->id] = [
                    'id' => $size->id,
                    'name' => $size->name,
                    'unit_of_measurement' => $size->unit_of_measurement,
                    'quantity' => $size->quantity,
                    'total' => $size->pivot->total,
                    'total_quantity' => $size->total_quantity,
                ];
            }

            if($transactionItem->quantity_by_piece) {
                $sizes['piece'] = [
                    'id' => 'piece',
                    'name' => 'Piece',
                    'unit_of_measurement' => UnitOfMeasurement::PIECE,
                    'quantity' => 1,
                    'total' => $transactionItem->quantity_by_piece,
                    'total_quantity' => $transactionItem->quantity_by_piece,
                ];
            }
        }

        return $sizes;
    }

    private function calculateSizeTotal($quantityPerSize = 0, $totalQuantity = 0) {
        return ceil(AttributeAccessor::divnum($totalQuantity, $quantityPerSize));
    }

    private function filterSelectedSizes($selectedSizes = [])
    {
        $filteredSelectedSizes = [];
        foreach($selectedSizes as $key => $selectedSize) {
            if(is_numeric($key) && $selectedSize['acquired_quantity']) {
                $filteredSelectedSizes[$key] = [
                    'total' => $this->calculateSizeTotal($selectedSize['quantity'], $selectedSize['acquired_quantity']),
                    'acquired_quantity' => $selectedSize['acquired_quantity'],
                ];
            }
        }
        return collect($filteredSelectedSizes);
    }

    public function attachAdjustmentRequestItemSizes(AdjustmentRequestItem $adjustmentRequestItem, $selectedSizes) {
        if($adjustmentRequestItem->adjustment_state == AdjustmentStateEnum::BAD_ORDER) {
            $selectedSizes = $this->filterSelectedSizes($selectedSizes);
            foreach($selectedSizes as $sizeId => $selectedSize) {
                $adjustmentRequestItem->sizes()->attach($sizeId, $selectedSize);
            }
        }
    }

    public function generateAdjustmentRequestItem(Request $request, AdjustmentRequest $adjustmentRequest, Model $transactionItem)
    {
        try {
            DB::beginTransaction();
            $adjustment = $adjustmentRequest->adjustment;
            $adjustmentAmount = $this->getAmount($request, $adjustment);
            $adjustmentRequestItem = new AdjustmentRequestItem($request->all());
            $adjustmentRequestItem->quantity              = collect($request->selected_sizes)->sum('total_quantity');
            $adjustmentRequestItem->adjustment_request_id = $adjustmentRequest->id;
            $adjustmentRequestItem->item_id               = $transactionItem->id;
            $adjustmentRequestItem->item_type             = get_class($transactionItem);
            $adjustmentRequestItem->price                 = $adjustmentAmount['price'];
            $adjustmentRequestItem->amount                = $adjustmentAmount['amount'];
            $adjustmentRequestItem->amount_difference     = $adjustmentAmount['amountDifference'];
            $adjustmentRequestItem->save();

            $adjustmentRequest->amount = $adjustmentRequest->adjustmentRequestItems->sum('amount_difference');
            $adjustmentRequest->update();

            // Map the selected sizes of Adjustment Request Item
            $this->attachAdjustmentRequestItemSizes($adjustmentRequestItem, $request->selected_sizes);

            // Check if Adjustment State is Bad Order and if isReturned is true.
            if($request->is_returned) {
                // Return item here.
            }

            // Generate Receipt

            // Add to Wallet the amount difference.

            // Add to Receivable.

            DB::commit();
        } catch(\Throwable $th) {
            DB::rollBack();
        }
    }
}
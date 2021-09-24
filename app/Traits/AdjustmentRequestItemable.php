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
    private function checkTransactionItemAvailability(Adjustment $adjustment, AdjustmentRequest $adjustmentRequest, $selectedItem) {
        $remainingTransactionItems = $this->getAvailableTransactionItems($adjustment, $adjustmentRequest);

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
                    })->where('adjustment_state', AdjustmentStateEnum::ADJUSTMENT_PRICE);
            })->latest()->first();

        $latestAdjustmentRequestItem = $latestAdjustmentRequest 
            ? $latestAdjustmentRequest->adjustmentRequestItems()
                ->whereHas('item', function($query) use($itemId) {
                    $query->where('item_id', $itemId);
                })->where('adjustment_state', AdjustmentStateEnum::ADJUSTMENT_PRICE)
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

    private function getAdjustmentTransactionPrice(Adjustment $adjustment, $itemId, $adjustmentState)
    {
        $transactionItem = $this->getAdjustmentTransactionItem($adjustment, $itemId);

        switch ($adjustment->transaction_type) {
            case Cart::class:
                $price = object_get($transactionItem, 'price_with_tax', 0);
                if($adjustmentState == AdjustmentStateEnum::BAD_ORDER) {
                    $price = object_get($transactionItem, 'unit_price_with_discount', 0);
                }
                break;

            case PurchaseOrder::class:
                $price = object_get($transactionItem, 'price', 0);
                break;
        }

        return $price;
    }

    private function getItemPrice(Adjustment $adjustment, $itemId, $adjustmentState = AdjustmentStateEnum::ADJUSTMENT_PRICE)
    {
        $latestAdjustmentRequestItem = $this->getLatestAdjustmentRequestItem($adjustment, $itemId);

        $latestAdjustmentRequestItemPrice = object_get($latestAdjustmentRequestItem, 'price', 0);

        if($adjustmentState == AdjustmentStateEnum::BAD_ORDER) {
            $latestAdjustmentRequestItemPrice = object_get($latestAdjustmentRequestItem, 'unit_price_with_discount', 0);
        }

        $transactionItem = $this->getAdjustmentTransactionPrice($adjustment, $itemId, $adjustmentState);

        $itemPrice = $latestAdjustmentRequestItem
            ? $latestAdjustmentRequestItemPrice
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
                    ? $transactionItemQuantity = object_get($transactionItem, 'quantity', 0)
                    : null;

                $adjustmentState == AdjustmentStateEnum::ADJUSTMENT_PRICE
                    ? $quantity = object_get($transactionItem, 'quantity', 0)
                    : null;
                break;

            case DocumentType::DEBIT:
                $adjustment->transaction_type == Cart::class 
                    ? $transactionItemQuantity = object_get($transactionItem, 'quantity', 0)
                    : null;

                $quantity = $transactionItemQuantity;
                break;
        }

        return ['quantity' => $quantity, 'transactionItemQuantity' => $transactionItemQuantity];
    }

    private function getAmount(Request $request, Adjustment $adjustment) {
        switch ($request->adjustment_state) {
            case AdjustmentStateEnum::ADJUSTMENT_PRICE:
                $adjustmentTransactionItem = $this->getAdjustmentTransactionItem($adjustment, $request->item_id);
                $transactionItemPriceWithTax = $adjustmentTransactionItem->price_with_tax;
                $percentageWithoutDiscountRate = ((100 - object_get($adjustmentTransactionItem, 'discount_rate', 0)) / 100);
                $totalTransactionItemAmount = ($request->quantity * $transactionItemPriceWithTax) * $percentageWithoutDiscountRate;
                $totalAdjustmentRequestItemAmount = ($request->price * $request->quantity) * $percentageWithoutDiscountRate;

                $price = $request->price;
                $amount = $totalAdjustmentRequestItemAmount;
                $amountDifference = abs(round($totalTransactionItemAmount - $totalAdjustmentRequestItemAmount, 2));
                break;

            case AdjustmentStateEnum::BAD_ORDER:
                $price = $request->price;
                $amount = $request->price * $request->quantity;
                $amountDifference = $amount;
                break;
        }

        return [
            'amount' => $amount ?? 0,
            'amountDifference' => $amountDifference ?? 0,
            'price' => $price ?? 0,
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
            $adjustmentRequestItem->quantity              = ($request->adjustment_state == AdjustmentStateEnum::ADJUSTMENT_PRICE) 
                                                            ? $transactionItem->quantity
                                                            : collect($request->selected_sizes)->sum('total_quantity');
            $adjustmentRequestItem->adjustment_request_id = $adjustmentRequest->id;
            $adjustmentRequestItem->item_id               = $transactionItem->id;
            $adjustmentRequestItem->item_type             = get_class($transactionItem);
            $adjustmentRequestItem->price                 = $adjustmentAmount['price'];
            $adjustmentRequestItem->amount                = $adjustmentAmount['amount'];
            $adjustmentRequestItem->amount_difference     = $adjustmentAmount['amountDifference'];
            $adjustmentRequestItem->save();

            $adjustmentRequest->amount = $adjustmentRequest->adjustmentRequestItems->sum('amount_difference');
            $adjustmentRequest->update();

            $this->attachAdjustmentRequestItemSizes($adjustmentRequestItem, $request->selected_sizes);
            DB::commit();
        } catch(\Throwable $th) {
            DB::rollBack();
        }
    }
}
<?php

namespace App\Traits\Cart;

use App\Enums\CartItemState;
use App\Enums\CartPaymentType;
use App\Enums\CartState;
use App\Enums\CollectionTransactionType;
use App\Enums\GeneralInventoryType;
use App\Enums\InventoryState;
use App\Models\CancelTransaction;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\CollectionTransaction;
use App\Models\Inventory;
use App\Models\Payment;
use App\Models\ReceiptItem;
use App\Traits\CollectionTrait;
use App\Traits\GeneralInventorable;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

trait CartVoidable
{
    use CollectionTrait;
    use GeneralInventorable;

    private function returnCartItemInventory(Cart $cart)
    {
        foreach ($cartItemInventories = DB::table('cart_item_inventory as cii')
            ->select('cii.id', 'cii.inventory_id', 'cii.cart_item_id', 'cii.item_id', 'cii.quantity')
            ->whereIn(
                'cii.cart_item_id',
                CartItem::select('id')
                    ->where('cart_id', $cart->id)->pluck('id')
            )->get() as $cartItemInventory) {
            $inventoryQuantity = (float) $cartItemInventory->quantity;
            if ($inventory = Inventory::where('id', $cartItemInventory->inventory_id)->first()) {
                $sourceInventory = Inventory::find($cartItemInventory->inventory_id);
                $inventory = new Inventory([
                    'item_id' => $cartItemInventory->item_id,
                    'user_id' => auth()->user()->id,
                    'purchase_price' => object_get($sourceInventory, 'purchase_price'),
                    'original_quantity' => $cartItemInventory->quantity,
                    'quantity' => $inventoryQuantity,
                    'purchase_date' => object_get($sourceInventory, 'purchase_date', Carbon::today()->format('Y-m-d')),
                    'received_at' => object_get($sourceInventory, 'purchase_date', Carbon::today()->format('Y-m-d')),
                    'state' => InventoryState::DRAFT,
                    'source_type' => CartItem::class,
                    'source_id' => $cartItemInventory->cart_item_id,
                    'expiration_at' => object_get($sourceInventory, 'expiration_at'),
                    'lot_number' => object_get($sourceInventory, 'lot_number'),
                ]);
                $inventory->save();
                $this->generateGeneralInventory($inventory, GeneralInventoryType::DEBIT(), $inventoryQuantity);
            }
        }
    }

    private function cancelCollectionTransaction(Cart $cart)
    {
        if ($cart->payment_type == CartPaymentType::CREDIT) {
            $collectionTransaction = CollectionTransaction::where('source_id', $cart->id)
                ->where('source_type', Cart::class)->first();

            if ($collectionTransaction) {
                foreach ($payments = Payment::where(
                    'collection_transaction_id',
                    $collectionTransaction->id
                )->get() as $payment) {
                    $paymentCollectionTransaction = CollectionTransaction::where('source_id', $payment->id)
                        ->where('source_type', Payment::class)->first();
                    $cancelCollectionTransactionPayment = $paymentCollectionTransaction->replicate([
                        'type',
                        'extra_parameter',
                        'transaction_code',
                        'payment_type',
                        'deleted_at'
                    ]);
                    $cancelCollectionTransactionPayment->user_id = auth()->user()->id;
                    $cancelCollectionTransactionPayment->type = CollectionTransactionType::CANCEL;
                    $cancelCollectionTransactionPayment->save();
                }

                if ($collectionTransaction->balance) {
                    $cancelTransaction = new CancelTransaction();
                    $cancelTransaction->user_id = auth()->user()->id;
                    $cancelTransaction->source_id = $collectionTransaction->id;
                    $cancelTransaction->source_type = get_class($collectionTransaction);
                    $cancelTransaction->save();

                    if ($collection = $collectionTransaction->collection) {
                        $lastPayment = CollectionTransaction::select(
                            'collection_transactions.amount',
                            'payments.date'
                        )
                            ->leftJoin('collection_transactions as cancelled', function ($leftJoin) {
                                $leftJoin->on('cancelled.id', 'collection_transactions.source_id')
                                    ->where('cancelled.type', CollectionTransactionType::CANCEL);
                            })
                            ->join('payments', 'payments.id', 'collection_transactions.source_id')
                            ->where('collection_transactions.type', CollectionTransactionType::PAYMENT)
                            ->where('collection_transactions.collection_id', $collection->id)
                            ->orderByDesc('payments.date')
                            ->first();

                        $collection->balance -= $collectionTransaction->amount;
                        $collection->last_payment = object_get($lastPayment, 'amount', 0);
                        $collection->last_payment_at = object_get($lastPayment, 'date');
                        $collection->save();
                    }

                    $remarks = 'Cart: ' . $cart->reference_number;

                    if ($cart->si_number) {
                        $receiptNumber = 'SI #' . $cart->si_number;
                    } elseif ($cart->dr_number) {
                        $receiptNumber = 'DR #' . $cart->dr_number;
                    } else {
                        $receiptNumber = null;
                    }

                    if ($receiptNumber) {
                        $remarks .= ' | Receipt Number: ' . $receiptNumber;
                    }

                    $this->collectionTransaction($cancelTransaction, $cart->customer, CollectionTransactionType::CANCEL(), $collectionTransaction->amount, null, $remarks);
                }
            }
        }
    }

    private function changeStateToVoid(Cart $cart)
    {
        $cart->state = CartState::VOID;
        $cart->save();
        DB::table('cart_items as ci')->where('ci.cart_id', $cart->id)
            ->update(['state' => CartItemState::VOID]);
        $cart->receipts()->update(['state' => CartState::VOID]);
        ReceiptItem::whereIn('receipt_id', $cart->receipts()->select('id')->pluck('id'))
            ->update(['state' => CartItemState::VOID]);
    }

    public function setCartToVoid(Cart $cart)
    {
        DB::beginTransaction();
        try {
            $this->returnCartItemInventory($cart);
            $this->cancelCollectionTransaction($cart);
            $this->changeStateToVoid($cart);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }
}

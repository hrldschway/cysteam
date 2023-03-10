<?php

namespace App\Traits\Cart;

use App\Enums\CartItemState;
use App\Enums\CartPaymentType;
use App\Enums\CartState;
use App\Enums\CollectionTransactionType;
use App\Enums\GeneralInventoryType;
use App\Enums\InventoryState;
use App\Enums\PaymentType;
use App\Models\CancelTransaction;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\CollectionTransaction;
use App\Models\Inventory;
use App\Models\Payment;
use App\Models\ReceiptItem;
use App\Traits\CollectionTrait;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

trait CartVoidable
{
    use CollectionTrait;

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
                $this->generateGeneralInventory($inventory, GeneralInventoryType::DEBIT, $inventoryQuantity);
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
                    $cancelPayment = $payment->replicate([
                        'date'
                    ]);
                    $cancelPayment->date = Carbon::today()->format('Y-m-d');
                    $cancelPayment->save();
                    $paymentCollectionTransaction = CollectionTransaction::where('source_id', $payment->id)
                        ->where('source_type', Payment::class)->first();
                    $cancelCollectionTransactionPayment = $paymentCollectionTransaction->replicate([
                        'source_id',
                        'type',
                        'extra_parameter',
                        'transaction_code',
                        'payment_type',
                        'deleted_at'
                    ]);
                    $cancelCollectionTransactionPayment->source_id = $cancelPayment->id;
                    $cancelCollectionTransactionPayment->type = CollectionTransactionType::CANCEL;
                    $cancelCollectionTransactionPayment->save();
                }

                if ($collectionTransaction->balance) {
                    $cancelTransaction = new CancelTransaction();
                    $cancelTransaction->user_id = auth()->user()->id;
                    $cancelTransaction->source_id = $collectionTransaction->id;
                    $cancelTransaction->source_type = get_class($collectionTransaction);
                    $cancelTransaction->save();

                    $amount = $collectionTransaction->balance ? $collectionTransaction->balance : $collectionTransaction->amount;
                    $collection = $collectionTransaction->collection;
                    $collection->balance -= $collectionTransaction->balance;
                    $collection->save();

                    $remarks = 'Cart: ' . $cart->reference_number;

                    $this->collectionTransaction($cancelTransaction, $cart->customer, CollectionTransactionType::CANCEL(), $amount, null, $remarks);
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

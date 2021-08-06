<?php

namespace App\Listeners\CartItems;

use App\Enums\CartItemState;
use App\Enums\GeneralInventoryType;
use App\Events\CartItems\ItemAdjustment;
use App\Models\BadOrder;
use App\Models\Refund;
use App\Traits\GeneralInventorable;
use App\Traits\PayableTransactionTrait;
use Illuminate\Support\Facades\DB;

class ApplyItemAdjustment
{
    use GeneralInventorable, PayableTransactionTrait;

    public function handle(ItemAdjustment $event)
    {
        try {
            DB::beginTransaction();
            switch ($event->state) {
                case CartItemState::REFUND:
                        $refund = new Refund();
                        $refund->cart_item_id = $event->cartItem->id;
                        $refund->quantity = $event->quantity;
                        $refund->amount = $event->amount;
                        $refund->remarks = $event->notes;
                        $refund->save();

                        $customer = $refund->cartItem->cart->customer;
    
                        if($customer && $customer->payable) {
                            $this->createPayableTransaction($refund, $customer->payable->id, $refund->amount, 'add', null, $refund->remarks);
                        }

                        $cartItem = $refund->cartItem;
                        if($cartItem->item->is_promo) {
                            foreach($cartItem->item->promoItems as $promoItem) {
                                $totalQuantity = $event->quantity * $promoItem->pivot->quantity;
                                $this->generateGeneralInventory($refund, GeneralInventoryType::DEBIT, 
                                    $totalQuantity, $promoItem->id);
                            }
                        } else {
                            $this->generateGeneralInventory($refund, GeneralInventoryType::DEBIT);
                        }
                    break;
    
                case CartItemState::BAD_ORDER:
                        $badOrder = new BadOrder();
                        $badOrder->cart_item_id = $event->cartItem->id;
                        $badOrder->quantity = $event->quantity;
                        $badOrder->amount = $event->amount;
                        $badOrder->remarks = $event->notes;
                        $badOrder->is_returned = $event->isReturned;
                        $badOrder->save();

                        $customer = $badOrder->cartItem->cart->customer;
                            
                        if($customer && $customer->payable) {
                            $this->createPayableTransaction($badOrder, $customer->payable->id, $badOrder->amount, 'add', null, $badOrder->remarks);
                        }
    
                        if($event->isReturned) {
                            $cartItem = $badOrder->cartItem;
                            if($cartItem->item->is_promo) {
                                foreach($cartItem->item->promoItems as $promoItem) {
                                    $totalQuantity = $event->quantity * $promoItem->pivot->quantity;
                                    $this->generateGeneralInventory($badOrder, GeneralInventoryType::DEBIT, $totalQuantity, $promoItem->id);
                                }
                            } else {
                                $this->generateGeneralInventory($badOrder, GeneralInventoryType::DEBIT);
                            }
                        }
                    break;
            }
            DB::commit();
        } catch(\Throwable $th) {
            DB::rollBack();
            throw $th;
        }
    }
}

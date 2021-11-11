<?php

namespace App\Listeners\CartItems;

use App\Enums\CartItemState;
use App\Enums\GeneralInventoryType;
use App\Enums\ItemType;
use App\Events\CartItems\ItemAdjustment;
use App\Models\BadOrder;
use App\Models\CartItem;
use App\Models\Refund;
use App\Traits\GeneralInventorable;
use App\Traits\PayableTransactionTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class ApplyItemAdjustment
{
    use GeneralInventorable, PayableTransactionTrait;

    private function generateCartItemGeneralInventories(Model $sourceModel, CartItem $cartItem, $returnQuantity = null)
    {
        $cartItem = $sourceModel->cartItem;
        $item = $cartItem->item;

        if($item->item_type === ItemType::SERVICES && $item->itemVariants->isNotEmpty()) {
            return true;
        }

        if($item->is_promo) {
            foreach($cartItem->item->promoItems as $promoItem) {
                $totalQuantity = $returnQuantity * $promoItem->pivot->quantity;
                $result = $this->generateGeneralInventory($sourceModel, GeneralInventoryType::DEBIT, $totalQuantity, $promoItem->id);
            }
        } else {
            $result = $this->generateGeneralInventory($sourceModel, GeneralInventoryType::DEBIT);
        }
        return $result;
    }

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

                        $generalInventoryResult = $this->generateCartItemGeneralInventories($refund, $refund->cartItem, $event->quantity);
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
                            $generalInventoryResult = $this->generateCartItemGeneralInventories($badOrder, $badOrder->cartItem, $event->quantity);
                        }
                    break;
            }
            DB::commit();
            if(request()->is('api/*')) { return $generalInventoryResult; }
        } catch(\Throwable $th) {
            DB::rollBack();
            throw $th;
            if(request()->is('api/*')) { return $th; }
        }
    }
}

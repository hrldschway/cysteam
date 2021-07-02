<?php

namespace App\Listeners\CartItems;

use App\Enums\CartItemState;
use App\Enums\GeneralInventoryType;
use App\Events\CartItems\ItemAdjustment;
use App\Models\BadOrder;
use App\Models\CreditMemo;
use App\Models\Refund;
use App\Traits\GeneralInventorable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\DB;

class ApplyItemAdjustment
{
    use GeneralInventorable;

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
    
                        $this->generateGeneralInventory($refund, GeneralInventoryType::DEBIT);
                    break;
    
                case CartItemState::BAD_ORDER:
                        $badOrder = new BadOrder();
                        $badOrder->cart_item_id = $event->cartItem->id;
                        $badOrder->quantity = $event->quantity;
                        $badOrder->amount = $event->amount;
                        $badOrder->remarks = $event->notes;
                        $badOrder->is_returned = $event->isReturned;
                        $badOrder->save();
    
                        if($event->isReturned) {
                            $this->generateGeneralInventory($badOrder, GeneralInventoryType::DEBIT);
                        }
                    break;
            }
            DB::commit();
        } catch(Throwable $th) {
            DB::rollBack();
        }
    }
}

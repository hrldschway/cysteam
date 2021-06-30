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

class ApplyItemAdjustment
{
    use GeneralInventorable;

    /**
     * Handle the event.
     *
     * @param  object  $event
     * @return void
     */
    public function handle(ItemAdjustment $event)
    {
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
                    $badOrder->save();
                break;
        }
    }
}

<?php

namespace App\Listeners\CartItems;

use App\Models\BadOrder;
use App\Models\CreditMemo;
use App\Models\Refund;
use App\Enums\CartItemState;
use App\Events\CartItems\ItemAdjustment;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class ApplyItemAdjustment
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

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
        
                    $creditMemo = new CreditMemo();
                    $creditMemo->source_type = Refund::class;
                    $creditMemo->source_id = $refund->id;
                    $creditMemo->customer_id = $event->cartItem->cart->customer_id;
                    $creditMemo->save();
                break;

            case CartItemState::BAD_ORDER:
                    $badOrder = new BadOrder();
                    $badOrder->cart_item_id = $event->cartItem->id;
                    $badOrder->quantity = $event->quantity;
                    $badOrder->amount = $event->amount;
                    $badOrder->remarks = $event->notes;
                    $badOrder->save();
        
                    $creditMemo = new CreditMemo();
                    $creditMemo->source_type = BadOrder::class;
                    $creditMemo->source_id = $badOrder->id;
                    $creditMemo->customer_id = $event->cartItem->cart->customer_id;
                    $creditMemo->save();
                break;
        }
    }
}

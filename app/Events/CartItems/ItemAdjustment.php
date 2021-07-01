<?php

namespace App\Events\CartItems;

use App\Enums\CartItemState;
use App\Models\CartItem;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ItemAdjustment
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public CartItem $cartItem;

    public $state;
    
    public $quantity;

    public $amount;

    public $notes;

    /**
     * Create a new event instance.
     *
     * @return void
     */
     public function __construct(CartItem $cartItem, $state = CartItemState::REFUND, $quantity = 0, $amount = 0, $notes = null)
     {
        $this->cartItem = $cartItem;
        $this->state = $state;
        $this->quantity = $quantity;
        $this->amount = $amount;
        $this->notes = $notes;
     }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return \Illuminate\Broadcasting\Channel|array
     */
    public function broadcastOn()
    {
        return new PrivateChannel('channel-name');
    }
}

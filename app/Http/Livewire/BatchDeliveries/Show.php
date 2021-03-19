<?php

namespace App\Http\Livewire\BatchDeliveries;

use App\Models\BatchDelivery;
use App\Models\Cart;
use App\Models\CartItem;
use Livewire\Component;
use Illuminate\Support\Facades\DB;

class Show extends Component
{
    public $batchDeliveryId;
    public $cartId = 0;

    public function mount($batchDeliveryId)
    {
        $this->batchDeliveryId = $batchDeliveryId;
    }

    public function render()
    {
        $batchDelivery = BatchDelivery::find($this->batchDeliveryId);

        $deliveries = $batchDelivery->deliveries;
        $cartIds = [];
        foreach ($deliveries as $delivery) {
            foreach ($delivery->carts as $cart) {
                $cartIds[] = $cart->id;
            }
        }

        $items = DB::table('cart_items')
                ->selectRaw('items.name, SUM(cart_items.quantity) as quantity')
                ->leftJoin('items', 'items.id', '=', 'cart_items.item_id')
                ->whereIn("cart_items.cart_id", $cartIds)
                ->groupBy('cart_items.item_id')
                ->get();
        dd($items);
        
        if ($this->cartId != 0) {
            $cart = Cart::find($this->cartId);

            $cartItems = $cart->cartItems;
        } else {
            $cartItems = [];
        }

        return view('livewire.batch-deliveries.show', compact('batchDelivery', 'deliveries', 'cartItems'));
    }

    public function delivery($cartId)
    {
        $this->cartId = $cartId;
    }
}

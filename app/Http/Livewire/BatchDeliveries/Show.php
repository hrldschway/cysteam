<?php

namespace App\Http\Livewire\BatchDeliveries;

use App\Models\BatchDelivery;
use App\Models\Cart;
use App\Models\CartItem;
use Livewire\Component;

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

            // foreach ($deliveries as $delivery) {
            //     $a = $delivery->carts()->whereHas('cartItems', function ($query) {
            //         $query->groupBy('item_id');
            //     })->get();
            // }
        // dd($batchDelivery);

        // $a = $batchDelivery->with(['deliveries.carts.cartItems' => function ($query) {
        //     $query->select('id', 'quantity');
        // }])->get();

        // dd($a);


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

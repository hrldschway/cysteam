<?php

namespace App\Http\Livewire\Pos;

use App\Models\Cart;
use App\Models\Trucking;
use Livewire\Component;

class TruckingList extends Component
{
    public $cartId;

    public $search;
    
    public $truckingId = null;

    public function mount($cartId)
    {
        $this->cartId = $cartId;
    }

    public function render()
    {
        $cart = Cart::find($this->cartId); 

        $truckings = Trucking::when($this->search, function($query) {
                $query->where('name', 'LIKE', '%' . $this->search . '%');
            })->orderBy('name')->get();
            
        return view('livewire.pos.trucking-list', compact('cart', 'truckings'));
    }
}

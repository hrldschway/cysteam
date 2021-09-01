<?php

namespace App\Http\Livewire\BatchDeliveries;

use App\Models\BatchDelivery;
use App\Models\Cart;
use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;

class Show extends Component
{
    use WithPagination;
    
    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'page' => ['except' => 1],
        'search' => ['except' => ''],
    ];

    public $search;
    public $batchDeliveryId;
    public $cartId = 0;

    public function confirmDelete($batchDeliveryId)
    {
        session()->flash('status', 'Batch delivery was deleted!');

        BatchDelivery::find($batchDeliveryId)->delete();

        return redirect()->route('batchDeliveries.index');
    }

    public function confirm($batchDeliveryId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['batchDeliveryId' => $batchDeliveryId]);
    }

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
                ->selectRaw('items.id, items.name, SUM(cart_items.quantity) as quantity')
                ->leftJoin('items', 'items.id', '=', 'cart_items.item_id')
                ->whereIn('cart_items.cart_id', $cartIds)
                ->groupBy('items.id', 'items.name')
                ->get();

        if ($this->cartId != 0) {
            $cart = Cart::find($this->cartId);

            $cartItems = $cart->cartItems()->whereHas('item', function ($query) {
                            $query->where('name', 'LIKE', '%' . $this->search . '%');
                        })->paginate();
        } else {
            $cartItems = [];
        }

        return view('livewire.batch-deliveries.show', compact('batchDelivery', 'deliveries', 'cartItems', 'items'));
    }

    public function delivery($cartId)
    {
        $this->cartId = $cartId;
    }

    public function closeDelivery()
    {
        $this->cartId = 0;
    }
}

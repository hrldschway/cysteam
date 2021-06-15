<?php

namespace App\Http\Livewire\CartItems;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Size;
use App\Traits\ComputeSaleTrait;
use App\Traits\GeneralInventorable;
use App\Traits\ItemAdjustmentTrait;
use Livewire\Component;
use Illuminate\Http\Request;

class AdjustmentForm extends Component
{
    use ItemAdjustmentTrait, ComputeSaleTrait, GeneralInventorable;

    public $cartId;
    
    public $cartItemId;

    public $cartItemSizes = [];

    public $state;

    public $notes;

    public $quantityByPiece = 0;

    public $totalAdjustItemQuantity = 0;

    protected function getCartItemSizes(CartItem $cartItem)
    {
        $cartItemSizes = [];

        foreach($cartItem->sizes as $size) {
            $currentSize = $cartItem->sizes()->where('sizes.id', $size->id)->first();
            $cartItemSizes[$size->id] = [
                'id' => $size->id,
                'total' => 0,
            ];
        }

        return $cartItemSizes;
    }

    protected function getTotalAdjustItemQuantity()
    {
        $cartItem = CartItem::find($this->cartItemId);

        $this->totalAdjustItemQuantity = 0;
        foreach($this->cartItemSizes as $cartItemSize) {
            $selectedSize = $cartItem->sizes()->where('sizes.id', $cartItemSize['id'])->first();
            if($selectedSize->pivot->total > $cartItemSize['total']) {
                $this->totalAdjustItemQuantity += $selectedSize->quantity * $cartItemSize['total'];
            } else {
                $this->totalAdjustItemQuantity += $selectedSize->total_quantity;
            }
        }
    
        if($cartItem->quantity_by_piece) {
            $this->totalAdjustItemQuantity += $this->quantityByPiece;
        }
    }

    protected function adjustCartItemSizes()
    {
        $cartItem = CartItem::find($this->cartItemId);

        foreach($this->cartItemSizes as $cartItemSize) {
            $selectedSize = $cartItem->sizes()->where('sizes.id', $cartItemSize['id'])->first();
            if($selectedSize->pivot->total > $cartItemSize['total']) {
                $selectedSize->pivot->total -= $cartItemSize['total'];
                $selectedSize->pivot->save();
            } else {
                $cartItem->sizes()->detach($selectedSize);
            }
        }
    }

    public function decreaseSelectedSize($size)
    {
        if($size == 'piece') {
            if($this->quantityByPiece > 0) {
                $this->quantityByPiece--;
            }
        } else {
            if($this->cartItemSizes[$size]['total'] > 0) {
                $this->cartItemSizes[$size]['total']--;
            }
        }

        $this->getTotalAdjustItemQuantity();
    }

    public function increaseSelectedSize($size)
    {
        $cartItem = CartItem::find($this->cartItemId);

        if($size == 'piece') {
            if($cartItem->quantity_by_piece > $this->quantityByPiece) {
                $this->quantityByPiece++;
            }
        } else {
            $selectedSize = $cartItem->sizes()->where('sizes.id', $size)->first();
            if($selectedSize->pivot->total > $this->cartItemSizes[$size]['total']) {
                $this->cartItemSizes[$size]['total'] += 1;
            }
        }

        $this->getTotalAdjustItemQuantity();
    }

    public function manualSelectedSize($value, $size)
    {
        $cartItem = CartItem::find($this->cartItemId);

        if($size == 'piece') {
            if($value < 0) {
                $this->quantityByPiece = 0;
            } elseif($cartItem->quantity_by_piece > $value && $value >= 0) {
                $this->quantityByPiece = $value;
            } else {
                $this->quantityByPiece = $cartItem->quantity_by_piece;
            }
        } else {
            $selectedSize = $cartItem->sizes()->where('sizes.id', $size)->first();
            if($value < 0) {
                $this->cartItemSizes[$size]['total'] = 0;
            } elseif($selectedSize->pivot->total > $value && $value >= 0) {
                $this->cartItemSizes[$size]['total'] = $value;
            } else {
                $this->cartItemSizes[$size]['total'] = $selectedSize->pivot->total;
            }
        }

        $this->getTotalAdjustItemQuantity();
    }

    public function adjustItem()
    {
        $cart = Cart::find($this->cartId);
        
        $cartItem = CartItem::find($this->cartItemId);

        $this->adjustCartItemSizes();
        
        $this->getTotalAdjustItemQuantity();
        
        request()->merge([
            'state' => $this->state,
            'adjust_quantity' => $this->totalAdjustItemQuantity,
            'notes' => $this->notes,
        ]);

        $this->adjust(request(), $cartItem->inventories, $cartItem);

        $this->computeSales(request(), $cart);

        session()->flash('status', 'The items was adjusted successfully!');

        return redirect()->route('cart.details', $cart->id);
    }

    public function mount($cartId, $cartItemId)
    {
        $this->cartId     = $cartId;
        $this->cartItemId = $cartItemId;
        $this->state      = 'Refund';
        $this->cartItemSizes = $this->getCartItemSizes(CartItem::find($cartItemId));
    }

    public function render()
    {
        $cart = Cart::find($this->cartId);

        $cartItem = CartItem::find($this->cartItemId);

        return view('livewire.cart-items.adjustment-form', compact('cart', 'cartItem'));
    }
}

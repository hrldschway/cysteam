<?php

namespace App\Http\Livewire;

use App\Models\Item;
use Livewire\Component;

class BookingItem extends Component
{
    public $items;
    public $itemPrices;

    public $item;
    public $booking;
    public $price;


    public function mount()
    {
        $this->items = Item::all();
        // $this->itemPrice = collect();
    }

    public function updatedItem($value)
    {
        if(Item::whereId($this->item)->exists()) {
            $this->itemPrice = Item::find($this->item)->price;
            // dump($this->itemPrice);
        }
    }
    
    public function render()
    {
        
        $itemPrice = 0;
        
        if(Item::whereId($this->item)->exists()) {
            $itemPrice = Item::find($this->item)->price;
        }

        // dump(Item::find($this->item));
        return view('livewire.booking-item', compact('itemPrice'));
    }
}

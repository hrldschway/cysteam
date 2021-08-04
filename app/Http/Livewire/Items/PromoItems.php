<?php

namespace App\Http\Livewire\Items;

use App\Models\Item;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class PromoItems extends Component
{
    public $itemId;

    public $quantities = [];

    private function getItem()
    {
        return Item::find($this->itemId);
    }

    private function getPromoItems()
    {
        $item = $this->getItem();
        return $item->promoItems()->orderBy('name')->paginate();
    }

    private function getQuantities()
    {
        $promoItems = $this->getPromoItems();
        $quantities = [];
        foreach($promoItems as $promoItem) {
            $quantities[$promoItem->id] = [
                'id' => $promoItem->id,
                'quantity' => trimTrailingZeroes($promoItem->pivot->quantity),
            ];
        }
        return $quantities;
    }

    public function decreaseSelectedQuantity($itemId)
    {
        if($this->quantities[$itemId]['quantity'] > 0) {
            $this->quantities[$itemId]['quantity']--;
        }
    }

    public function manualSelectedQuantity($value, $itemId)
    {
        $totalValue = floatval($value);

        $this->quantities[$itemId]['quantity'] = $totalValue;

        if($totalValue <= 0) {
            $this->quantities[$itemId]['quantity'] = 0;
        }
    }

    public function increaseSelectedQuantity($itemId)
    {
        $this->quantities[$itemId]['quantity'] += 1;
    }

    public function save()
    {
        $item = $this->getItem();

        DB::transaction(function() use($item) {
            foreach($this->quantities as $quantity) {
                $item->promoItems()->updateExistingPivot($quantity['id'], ['quantity' => $quantity['quantity']]);
            }
        });

        session()->flash('status', 'The promo items quantity was updated.');

        return redirect()->route('items.show', $item->id);
    }

    public function mount($itemId)
    {
        $this->itemId = $itemId;
        $this->quantities = $this->getQuantities();
    }

    public function render()
    {
        $item = $this->getItem();

        $promoItems = $this->getPromoItems();

        return view('livewire.items.promo-items', compact('item', 'promoItems'));
    }
}

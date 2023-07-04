<?php

namespace App\Http\Livewire\Pricings\PricingItems;

use App\Models\Item;
use App\Models\Pricing;
use App\Models\PricingItem;
use Illuminate\Validation\Rule;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $pricing;
    public $pricingItem;
    public $itemOriginalPrice;

    protected function rules()
    {
        return [
            'pricingItem.item_id' => ['bail', 'required', 'exists:items,id', 
                Rule::unique('pricing_items', 'item_id')
                    ->where(function ($query) {
                        $query->where('pricing_id', $this->pricing->id); 
                        $query->where('id', '!=', $this->pricingItem->id); 
                    })
            ],
            'pricingItem.discount' => ['bail', 'required', 'numeric', 'gt:0'],
            'pricingItem.is_percentage' => ['bail', 'boolean'],
        ];
    }

    public function mount($pricingId, $pricingItemId = null)
    {
        $this->pricing = Pricing::find($pricingId);
        $this->pricingItem = PricingItem::findOrNew($pricingItemId);
        $this->pricingItem->is_percentage = $this->pricingItem->id ? 
            $this->pricingItem->is_percentage : true;
    }

    public function updatedPricingItemItemId($value)
    {
        $item = Item::find($value);
        $this->itemOriginalPrice = $item->price_with_tax;
    }

    public function save()
    {
        $this->validate();

        $statusMessage = $this->pricingItem->id ? 
        'The pricing item was successfully updated.' : 
        'The pricing item was successfully created.';
        
        $this->pricingItem->pricing_id = $this->pricing->id;
        $this->pricingItem->save();

        $this->closeModal();
        $this->emitTo('pricings.pricing-items.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function render()
    {
        return view('livewire.pricings.pricing-items.form');
    }
}

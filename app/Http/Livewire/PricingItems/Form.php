<?php

namespace App\Http\Livewire\PricingItems;

use App\Models\Item;
use App\Models\Pricing;
use App\Models\PricingItem;
use Livewire\Component;

class Form extends Component
{
    public $pricingId;

    public $pricingItemId;

    public $selectedItem;

    public $itemPrice;

    public $discount;

    public $isPercentage;

    public $perPage = 15;

    public $search;

    protected $queryString = [
        'search' => ['except' => ''],
    ];

    protected function rules()
    {
        return [
            'selectedItem' => ['required', 'exists:items,id'],
            'discount' => ['nullable', 'numeric', 'min:0'],
        ];
    }

    protected function getPricingItemPosition()
    {
        $pricing = Pricing::find($this->pricingId);

        $pricingItems = $pricing->pricingItems()
            ->when($this->search, function($query) {
                $query->whereHas('item', function($query) {
                    $query->where('name', 'LIKE', '%' . $this->search . '%');
                });
            })->join('items', 'pricing_items.item_id', '=', 'items.id')
            ->orderBy('items.name')
            ->select('pricing_items.*')
            ->pluck('pricing_items.id');

        return $this->pricingItemId
            ? $pricingItems->search($this->pricingItemId) + 1
            : 1;
    }

    protected function getPageNumber()
    {
        return (int) ceil($this->getPricingItemPosition() / $this->perPage);
    }

    protected function getSearch()
    {
        return $this->pricingItemId ? $this->search : null;
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function updatedSelectedItem($value)
    {
        $item = Item::find($value);

        $item && $this->itemPrice = (env('VATABLE') == 1 
            ? $item->vatable_price : $item->price);
    }

    public function save()
    {
        $pricing = Pricing::find($this->pricingId);

        $pricingItem = PricingItem::find($this->pricingItemId);

        !$pricingItem && $pricingItem = new PricingItem();

        $pricingItem->pricing_id = $pricing->id;
        $pricingItem->item_id = $this->selectedItem;
        $pricingItem->discount = $this->discount;
        $pricingItem->is_percentage = $this->isPercentage;
        $pricingItem->save();

        session()->flash('status', 'The pricing item was '
            . ($this->pricingItemId ? 'updated.' : ' created.'));
        
        $this->pricingItemId = $pricingItem->id;

        return redirect()->to(route('pricings.show', [
            'pricing' => $pricing->id,
            'search' => $this->getSearch(),
            'page' => $this->getPageNumber(),
            ]) . '#pricing-item-' . $this->pricingItemId);
    }

    public function mount($pricing, $pricingItem = null, $search = null)
    {
        $this->pricingId = $pricing;
        $this->pricingItemId = $pricingItem;
        $this->search = $search;
        $this->discount = 0;
        $this->isPercentage = true;

        $pricingItem = PricingItem::find($this->pricingItemId);

        if($pricingItem) {
            $this->selectedItem = $pricingItem->item_id;
            $this->itemPrice = env('VATABLE') == 1 
                ? $pricingItem->item->vatable_price 
                : $pricingItem->item->price;
            $this->discount = $pricingItem->discount;
            $this->isPercentage = $pricingItem->is_percentage;
        }
    }

    public function render()
    {
        $pricing = Pricing::find($this->pricingId);

        $pricingItem = PricingItem::find($this->pricingItemId);
        
        !$pricingItem && $pricingItem = new PricingItem();

        return view('livewire.pricing-items.form', compact('pricing', 'pricingItem'));
    }
}

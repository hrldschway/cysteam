<?php

namespace App\Http\Livewire\Pricings;

use App\Models\Pricing;
use App\Models\PricingItem;
use Livewire\Component;
use Livewire\WithPagination;

class PricingItems extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search = null;

    protected $queryString = [
        'search' => ['except' => ''],
        'page' => ['except' => 1],
    ];

    public $pricingId;

    protected function getPricingItems()
    {
        $pricing = Pricing::find($this->pricingId);

        $pricingItems = $pricing->pricingItems()
            ->when($this->search, function($query) {
                $query->whereHas('item', function($query) {
                    $query->where('name', 'LIKE', '%' . $this->search . '%');
                });
            })->join('items', 'pricing_items.item_id', '=', 'items.id')
            ->orderBy('items.name')->select('pricing_items.*')
            ->paginate();

        return $pricingItems;
    }

    public function updatedSearch()
    {
        $this->reset('page');
    }

    public function confirmDelete($pricingItemId)
    {
        session()->flash('status', 'Pricing item was deleted!');

        PricingItem::find($pricingItemId)->delete();
    }

    public function confirm($pricingItemId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['pricingItemId' => $pricingItemId]);
    }

    public function mount($pricingId)
    {
        $this->pricingId = $pricingId;
    }

    public function render()
    {
        $pricing = Pricing::find($this->pricingId);

        $pricingItems = $this->getPricingItems();

        return view('livewire.pricings.pricing-items', compact('pricing', 'pricingItems'));
    }
}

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

    public $searchQuery = null;

    public Pricing $pricing;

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
        $this->pricing = Pricing::find($pricingId);
    }

    public function render()
    {
        $pricingItems = $this->pricing->pricingItems()
            ->when($this->searchQuery, function($query) {
                $query->whereHas('item', function($query) {
                    $query->where('name', 'LIKE', '%' . $this->searchQuery . '%');
                });
            })->paginate();

        return view('livewire.pricings.pricing-items', compact('pricingItems'));
    }
}

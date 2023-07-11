<?php

namespace App\Http\Livewire\Pricings\PricingItems;

use App\Models\Pricing;
use App\Models\PricingItem;
use App\Traits\CustomWithPagination;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Index extends Component
{
    use LivewireAlert, CustomWithPagination;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => '']
    ];

    public $search;
    public $pricing;

    public function mount($pricingId)
    {
        $this->pricing = Pricing::find($pricingId);
    }

    public function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deletePricingItem'
        ];
    }

    public function delete(PricingItem $pricingItem)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Pricing Item',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deletePricingItem',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['pricingItem' => $pricingItem->id]
        ]);
    }

    public function deletePricingItem($data)
    {
        if ($pricingItem = PricingItem::find(Arr::get($data, 'data.pricingItem'))) {
            $pricingItem->delete();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The pricing item has been deleted.',
            ]);
        }
    }

    public function render()
    {
        $pricingItems = $this->pricing->pricingItems()
            ->searchPricingItems($this->search)
                ->orderByDesc('id')->paginate();

        return view('livewire.pricings.pricing-items.index', 
            compact('pricingItems'));
    }
}

<?php

namespace App\Http\Livewire\Pricings;

use App\Models\Pricing;
use App\Traits\CustomWithPagination;
use Illuminate\Support\Arr;
use Livewire\Component;
use Illuminate\Support\Str;
use Jantinnerezo\LivewireAlert\LivewireAlert;

class Index extends Component
{
    use LivewireAlert, CustomWithPagination;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'page' => ['except' => 1],
        'search' => ['except' => '']
    ];

    public $search;

    public function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deletePricing'
        ];
    }

    public function delete(Pricing $pricing)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Pricing',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deletePricing',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['pricing' => $pricing->id]
        ]);
    }

    public function deletePricing($data)
    {
        if ($pricing = Pricing::find(Arr::get($data, 'data.pricing'))) {
            $pricing->delete();

            foreach ($pricing->pricingItems as $pricingItem) {
                $pricingItem->delete();
            }

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The pricing has been deleted.',
            ]);
        }
    }

    public function render()
    {
        $pricings = Pricing::searchPricings($this->search)
            ->orderByDesc('id')->paginate();

        return view('livewire.pricings.index', compact('pricings'));
    }
}

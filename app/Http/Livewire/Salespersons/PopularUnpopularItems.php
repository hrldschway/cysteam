<?php

namespace App\Http\Livewire\Salespersons;

use App\Traits\ItemSalesTrait;
use Illuminate\Http\Request;
use Livewire\Component;

class PopularUnpopularItems extends Component
{
    use ItemSalesTrait;

    public $salespersonId;
    public $selectedSupplier = 'All';

    public function mount($salespersonId)
    {
        $this->salespersonId = $salespersonId;
    }

    public function render(Request $request)
    {
        $allItems = $this->popularAndUnpopularItems($request, $this->salespersonId, $this->selectedSupplier)->orderBy('quantity', $request->orderBy)->get();
        $allItems->map(function ($allItem, $index) {
            $allItem->number = $index + 1;
            return $allItem;
        });

        return view('livewire.salespersons.popular-unpopular-items', compact('allItems'));
    }
}

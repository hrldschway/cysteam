<?php

namespace App\Http\Livewire\Pos;

use App\Models\Item;
use App\Models\Section;
use Livewire\Component;
use Livewire\WithPagination;

class Small extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'page' => ['except' => 1],
        'search' => ['except' => ['', 'All']],
    ];

    public $search;

    public $section = 'all';

    public $selectedItems = [];

    public $selectedItemsQuantity = [];

    public $vatableSales = 0;

    public $vatAmount = 0;

    public $totalAmount = 0;

    protected function computeTotal()
    {
        $vatableSales = 0;
        $vatAmount = 0;

        foreach($this->selectedItems as $selectedItem) {
            $item = Item::find($selectedItem);
            $vatableSales += $item->price * floatval($this->selectedItemsQuantity[$selectedItem]);
            $vatAmount = $vatableSales * 0.12;
        }

        $this->vatableSales = $vatableSales;
        $this->vatAmount = $vatAmount;
        $this->totalAmount = $vatableSales + $vatAmount;
    }

    public function updatedSelectedItemsQuantity()
    {
        $this->computeTotal();
    }

    public function addToBasket($itemId) {
        if(!in_array($itemId, $this->selectedItems)) {
            array_push($this->selectedItems, $itemId);
            $this->selectedItemsQuantity[$itemId] = 1;
        } else {
            $this->selectedItemsQuantity[$itemId] += 1;
        }
        $this->computeTotal();
    }

    public function increaseQuantity($itemId)
    {
        $this->selectedItemsQuantity[$itemId] += 1;
        $this->computeTotal();
    }

    public function decreaseQuantity($itemId)
    {
        $this->selectedItemsQuantity[$itemId] -= 1;
        $this->computeTotal();
    }

    public function removeBasketItem($itemId)
    {
        unset($this->selectedItems[$itemId]);
        $this->computeTotal();
    }

    public function clearAll()
    {
        $this->selectedItems = [];
        $this->computeTotal();
    }

    public function checkout()
    {  
        $basketItems = Item::find($this->selectedItems);
        // dd($this->selectedItems);
        return redirect()->route('small_pos.kitchen_monitor', ['basketItems' => $basketItems]);
    }

    public function save()
    {
        $basketItems = Item::all();

        return redirect()->route('small_pos.kitchen_monitor', compact('basketItems'));
    }

    public function render()
    {
        $selectedSection = $this->section;

        $items = Item::searchItems($this->search)->when($selectedSection != 'all', function($query) use($selectedSection) {
            $query->whereHas('section', function($query) use($selectedSection) {
                $query->where('name', $selectedSection);
            });
        })->get();

        $sections = Section::all();

        $basketItems = Item::find($this->selectedItems);

        return view('livewire.pos.small', compact('items', 'sections', 'basketItems'));
    }
}

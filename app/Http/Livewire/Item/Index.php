<?php

namespace App\Http\Livewire\Item;

use App\Enums\ItemType;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Item;
use App\Models\Section;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme  = 'bootstrap';

    public $search;

    public $category = 'All';

    public $section = 'All';

    public $brand = 'All';

    public $selectedState = ItemType::GOODS;

    public $itemTypes;

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function confirmDelete($itemId)
    {
        session()->flash('status', 'Item was deleted!');

        Item::find($itemId)->delete();
    }

    public function confirm($itemId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['itemId' => $itemId]);
    }

    public function mount()
    {
      $this->itemTypes = ItemType::getValues();
    }

    public function render()
    {
        $categories = Category::whereHas('items')->get();

        $brands = Brand::whereHas('items')->get();

        $sections = Section::whereHas('items')->get();

        $items = Item::searchItems($this->search)
            ->when($this->category != 'All', function($query) {
                $query->where('category_id', $this->category);
            })->when($this->brand != 'All', function($query) {
                $query->where('brand_id', $this->brand);
            })->when($this->section != 'All', function($query) {
                $query->where('section_id', $this->section);
            })->when($this->selectedState != 'All', function ($query) {
                $query->where('item_type', $this->selectedState);
            })
            ->orderBy('name')->paginate();

        return view('livewire.item.index', compact('items', 'categories', 'brands', 'sections'));
    }
}

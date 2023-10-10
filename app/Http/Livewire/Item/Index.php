<?php

namespace App\Http\Livewire\Item;

use App\Enums\ItemHistoryType;
use App\Enums\ItemType;
use App\Events\Items\ItemHistoryWasGenerated;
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
    public $selectedState = 'All';
    public $itemTypes;

    public $itemId;
    public $isModal = false;
    public $name;

    public $isPriceModal = false;
    public $price, $price_with_tax;

    protected function rules()
    {       
        return [
            'name' => ['required'],
        ];
    }

    private function resetForm()
    {
        $this->reset([
            'name'
        ]);
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function openEditModal(Item $item)
    {
        $this->itemId = $item->id;

        $this->name = $item->name;

        $this->isModal = true;
    }

    public function closeCreateModal()
    {
        $this->isModal = false;
        $this->resetForm();
    }

    public function store()
    {   
        $validated = $this->validate();

        $item = Item::find($this->itemId);
        $item->name = $this->name;
        $item->save();

        session()->flash('message', 'Name was updated!');

        $this->resetForm();
        
        $this->closeCreateModal();
    }

    public function openPriceModal(Item $item)
    {
        $this->itemId = $item->id;

        $this->price = $item->price;

        $this->price_with_tax = $item->price_with_tax;

        $this->isPriceModal = true;
    }

    public function closePriceModal()
    {
        $this->isPriceModal = false;
    }

    public function storePrice()
    {   
        $item = Item::find($this->itemId);
        $previousPrice = object_get($item, 'price_with_tax', 0);
        $item->price = $this->price;
        $item->save();

        event(new ItemHistoryWasGenerated(ItemHistoryType::PRICE(), $item->id, $previousPrice, $item->price_with_tax, auth()->user()->id));

        session()->flash('message', 'Price was updated!');
        
        $this->closePriceModal();
    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }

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
        $itemsStats = Item::all();
        $itemGoods = $itemsStats->where('item_type', ItemType::GOODS)->count();
        $itemServices = $itemsStats->where('item_type', ItemType::SERVICES)->count();
        $itemRentals = $itemsStats->where('item_type', ItemType::RENTAL)->count();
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

        return view('livewire.item.index', 
            compact(
                'items', 
                'categories', 
                'brands', 
                'sections',
                'itemGoods',
                'itemServices',
                'itemRentals'
            )
        );
    }
}

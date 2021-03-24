<?php

namespace App\Http\Livewire;

use App\Models\Brand;
use App\Models\Cart;
use App\Models\Category;
use App\Models\Item;
use Livewire\Component;
use Livewire\WithPagination;

class FilterItemByBrand extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $cartId;

    public $brands;

    public $categories;

    public $selectedBrand;

    public $selectedCategory;

    public $selectedCheckCategories = [];

    public $search = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingSelectedBrand()
    {
        $this->resetPage();
    }

    public function mount($cartId)
    {
        $this->cartId = $cartId;
        $this->brands = Brand::all('id', 'name');
        $this->categories = Category::all('id', 'name');
    }

    public function render()
    {
        $cart = Cart::find($this->cartId);

        $items = Item::when(!empty(trim($this->selectedBrand)), function($query) {
            $query->orWhere('brand_id', $this->selectedBrand);
        })
        ->when(!empty(trim($this->selectedCategory)), function($query) {
            $query->orWhere('category_id', $this->selectedCategory);
        })
        ->searchItems($this->search)->paginate(10);

        return view('livewire.filter-item-by-brand', compact('cart', 'items'));
    }
}

<?php

namespace App\Http\Livewire;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Item;
use Livewire\Component;
use Livewire\WithPagination;

class FilterItemByBrand extends Component
{
    use WithPagination;

    /**
     * Set the pagination theme.
     *
     * @var string
     */
    protected $paginationTheme = 'bootstrap';

    /**
     * Display the list of brands.
     *
     * @var object
     */
    public $brands;

    /**
     * Display the list of brands.
     *
     * @var object
     */
    public $categories;

    /**
     * Get the selected brand id.
     *
     * @var integer
     */
    public $selectedBrand;

    public $selectedCategory;

    public $selectedCheckCategories = [];

    /**
     * Set the search query value.
     *
     * @var string
     */
    public $search = '';

    /**
     * Reset the pagination page if the search is being modified.
     *
     * @return void
     */
    public function updatingSearch()
    {
        $this->resetPage();
    }

    /**
     * Reset the pagination page if the search is being modified.
     *
     * @return void
     */
    public function updatingSelectedBrand()
    {
        $this->resetPage();
    }

    /**
     * Set the initial values of component.
     *
     * @return void
     */
    public function mount()
    {
        $this->brands = Brand::all('id', 'name');
        $this->categories = Category::all('id', 'name');
    }

    /**
     * Render the component.
     *
     * @return void
     */
    public function render()
    {
        $items = Item::when(!empty(trim($this->selectedBrand)), function($query) {
            $query->orWhere('brand_id', $this->selectedBrand);
        })
        ->when(!empty(trim($this->selectedCategory)), function($query) {
            $query->orWhere('category_id', $this->selectedCategory);
        })
        ->searchItems($this->search)->paginate(10);

        return view('livewire.filter-item-by-brand', compact('items'));
    }
}

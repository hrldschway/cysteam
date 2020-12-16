<?php

namespace App\Http\Livewire;

use App\Models\Brand;
use App\Models\Medicine;
use Livewire\Component;
use Livewire\WithPagination;

class FilterMedicineByBrand extends Component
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
     * Get the selected brand id.
     *
     * @var integer
     */
    public $selectedBrand;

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
    }

    /**
     * Render the component.
     *
     * @return void
     */
    public function render()
    {
        $medicines = Medicine::when(!empty($this->selectedBrand), function($query) {
            $query->where('brand_id', $this->selectedBrand);
        })->hasInventoryQuantity()
        ->searchMedicines($this->search)->paginate(15);

        return view('livewire.filter-medicine-by-brand', compact('medicines'));
    }
}

<?php

namespace App\Http\Livewire\Brands;

use App\Models\Brand;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme  = 'bootstrap';

    public $search;

    public $isModal = false;

    public $brandId;

    public $name;

    // public $isButtonEnabled = true;

    protected function rules()
    {
        return [
            'name' => ['bail', 'required'],
        ];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    private function resetForm()
    {
        $this->name = '';
        $this->brandId = '';
    }

    public function store()
    {
        $validated = $this->validate();

        Brand::updateOrCreate(['id' => $this->brandId], [
            'name' => $this->name,
        ]);

        session()->flash('message', $this->brandId ? 'Brand was updated.' : 'Brand was created.');

        $this->resetForm();
        
        $this->closeCreateModal();

    }

    public function openCreateModal()
    {
        $this->isModal = true;
    }

    public function closeCreateModal()
    {
        $this->resetForm();

        $this->isModal = false;    
    }

    public function openEditModal($brandId)
    {
        $brand = Brand::find($brandId);
        $this->brandId = $brandId;

        $this->name = $brand->name;

        $this->isModal = true;
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function confirmDelete($brandId)
    {
        session()->flash('message', 'Brand was deleted!');

        Brand::find($brandId)->delete();
    }

    public function confirm($brandId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['brandId' => $brandId]);
    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function render()
    {
        $brands = Brand::searchBrands($this->search)->latest()->paginate(15);

        return view('livewire.brands.index', compact('brands'));
    }
}

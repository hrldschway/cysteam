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

    public $brandId, $name;
    public $isButtonEnabled = true;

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
    
    public function updatedSearch()
    {
        $this->resetPage();
    }

    private function resetForm()
    {
        $this->reset([
            'name',
            'brandId',
            'isButtonEnabled',
        ]);
    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->isModal = true;
    }

    public function closeCreateModal()
    {
        $this->isModal = false;    
    }

    public function openEditModal($brandId)
    {
        $this->reset('isButtonEnabled');

        $brand = Brand::find($brandId);
        $this->brandId = $brandId;

        $this->name = $brand->name;

        $this->isModal = true;
    }

    public function confirm($brandId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['brandId' => $brandId]);
    }

    public function confirmDelete($brandId)
    {
        session()->flash('message', 'Brand was deleted!');

        Brand::find($brandId)->delete();
    }
    
    public function store()
    {
        $validated = $this->validate();

        if (!$this->isButtonEnabled) {
            return;
        }

        Brand::updateOrCreate(['id' => $this->brandId], [
            'name' => $validated['name'],
        ]);

        session()->flash('message', $this->brandId ? 'Brand was updated.' : 'Brand was created.');
        
        $this->isButtonEnabled = false;
        
        $this->closeCreateModal();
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

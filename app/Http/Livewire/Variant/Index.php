<?php

namespace App\Http\Livewire\Variant;

use App\Models\Variant;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;

    public $isModal = false;
    public $variantId;
    public $name, $acronym;

    protected function rules()
    {
        return [
            'name' => ['required', 'unique:variants,name,' . $this->variantId],
            'acronym' => ['nullable']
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
        $this->reset(['variantId', 'name', 'acronym']);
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

    public function openEditModal($variantId)
    {
        $variant = Variant::find($variantId);
        $this->variantId = $variantId;

        $this->name = $variant->name;
        $this->acronym = $variant->acronym;

        $this->isModal = true;
    }
    
    public function store()
    {
        $validated = $this->validate();

        Variant::updateOrCreate(['id' => $this->variantId], [
            'name' => $validated['name'],
            'acronym' => $validated['acronym']
        ]);

        session()->flash('message', $this->variantId ? 'Variant was updated.' : 'Variant was created.');
        
        $this->closeCreateModal();
    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function render()
    {
        $variants = Variant::where('name', 'LIKE', '%' . $this->search . '%')
            ->orWhere('acronym', 'LIKE', '%' . $this->search . '%')
            ->paginate();

        return view('livewire.variant.index', compact('variants'));
    }
}

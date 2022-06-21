<?php

namespace App\Http\Livewire\Barangay;

use App\Models\Barangay;
use App\Models\Municipality;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme  = 'bootstrap';

    public $search;

    public $isModal = false;

    public $barangayId;

    public $selectedMunicipality;

    public $municipalities;

    public $name, $municipality_id;

    protected function rules()
    {
        return [
            'name' => ['required'],
            'municipality_id' => ['required'],
        ];
    }

    protected $validationAttributes = [
        'municipality_id' => 'municipality',
    ];

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    private function resetForm()
    {
        $this->reset([
            'name',
            'municipality_id',
            'selectedMunicipality',
            'municipalities',
            'barangayId'
        ]);
    }

    public function getMunicipalities()
    {
        $this->dispatchBrowserEvent('load-municipalities');
    }

    public function store()
    {
        $validated = $this->validate();

        Barangay::updateOrCreate(['id' => $this->barangayId], [
            'name' => $this->name,
            'municipality_id' => $this->municipality_id,
        ]);

        session()->flash('message', $this->barangayId ? 'Barangay was updated.' : 'Barangay was created.');

        $this->resetForm();
        
        $this->closeCreateModal();

    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->getMunicipalities();
        $this->isModal = true;
    }

    public function closeCreateModal()
    {
        if ($this->municipality_id) {
            $this->dispatchBrowserEvent('reset-selected-municipality');
        }
 
        $this->resetForm();

        $this->isModal = false;    
    }

    public function openEditModal($barangayId)
    {
        $barangay = Barangay::find($barangayId);
        $this->barangayId = $barangayId;

        $this->name = $barangay->name;
        $this->municipality_id = $barangay->municipality_id;

        $municipality = Municipality::find($barangay->municipality->id);
        $this->selectedMunicipality = $municipality->name;

        $this->isModal = true;
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function confirmDelete($barangayId)
    {
        session()->flash('message', 'Barangay was deleted!');

        Barangay::find($barangayId)->delete();
    }

    public function confirm($barangayId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['barangayId' => $barangayId]);
    }

    public function updateSearch()
    {
        $this->resetPage();
    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function render()
    {
        $barangays = Barangay::searchBarangays($this->search)->orderBy('name')->paginate(15);

        return view('livewire.barangay.index', compact('barangays'));
    }
}

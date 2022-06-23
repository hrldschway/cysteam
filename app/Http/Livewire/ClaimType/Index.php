<?php

namespace App\Http\Livewire\ClaimType;

use App\Models\ClaimType;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme  = 'bootstrap';

    public $search;

    public $isModal = false;

    public $claimTypeId;

    public $title, $description;

    protected function rules()
    {
        return [
            'title' => ['bail', 'required'],
            'description' => ['nullable'],
        ];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    private function resetForm()
    {
        $this->title = '';
        $this->description = '';
        $this->claimTypeId = '';
    }

    public function store()
    {
        $validated = $this->validate();

        ClaimType::updateOrCreate(['id' => $this->claimTypeId], [
            'title' => $this->title,
            'description' => $this->description,
        ]);

        session()->flash('message', $this->claimTypeId ? 'Claim Type was updated.' : 'Claim Type was created.');

        $this->resetForm();
        
        $this->closeCreateModal();

    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->isModal = true;
    }

    public function closeCreateModal()
    {
        $this->resetForm();

        $this->isModal = false;    
    }

    public function openEditModal($claimTypeId)
    {
        
        $claimType = ClaimType::find($claimTypeId);
        $this->claimTypeId = $claimTypeId;

        $this->title = $claimType->title;
        $this->description = $claimType->description;

        $this->isModal = true;
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function confirmDelete($claimTypeId)
    {
        session()->flash('message', 'Claim Type was deleted!');

        ClaimType::find($claimTypeId)->delete();
    }

    public function confirm($claimTypeId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['claimTypeId' => $claimTypeId]);
    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }
    
    public function render()
    {
        $claimTypes = ClaimType::searchClaimTypes($this->search)->latest()->paginate();

        return view('livewire.claim-type.index', compact('claimTypes'));
    }
}

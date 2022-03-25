<?php

namespace App\Http\Livewire\Reasons;

use App\Models\Reason;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;

    
    public $isModal = false;

    public $reasonId;

    public $title;

    protected function rules()
    {
        return [
            'title' => ['bail', 'required', 'unique:reasons,title'],
        ];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    private function resetForm()
    {
        $this->title = '';
        $this->reasonId = '';
    }

    public function store()
    {

        $validated = $this->validate();

        Reason::updateOrCreate(['id' => $this->reasonId], [
            'title' => $this->title
        ]);

        session()->flash('message', $this->reasonId ? 'Reason was updated.' : 'Reason was created.');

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

    public function openEditModal($reasonId)
    {
        $reason = Reason::find($reasonId);
        $this->reasonId = $reasonId;

        $this->title = $reason->title;

        $this->isModal = true;
    }

    public function confirmDelete($reasonId)
    {
        session()->flash('message', 'Reason was deleted!');

        Reason::find($reasonId)->delete();
    }

    public function confirm($reasonId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['reasonId' => $reasonId]);
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function getReasons()
    {
        $reasons = Reason::latest();

        if ($this->search) {
            $reasons->where('title', 'LIKE', '%' . $this->search . '%');
        }

        return $reasons->paginate();
    }

    public function render()
    {
        $reasons = $this->getReasons();

        return view('livewire.reasons.index', compact('reasons'));
    }
}

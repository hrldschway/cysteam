<?php

namespace App\Http\Livewire\AccountTitle;

use App\Models\AccountTitle;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;

    public $isModal = false;

    public $accountTitleId;

    public $name;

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
        $this->accountTitleId = '';
    }

    public function store()
    {
        $validated = $this->validate();

        AccountTitle::updateOrCreate(['id' => $this->accountTitleId], [
            'name' => $this->name,
        ]);

        session()->flash('message', $this->accountTitleId ? 'Account Title was updated.' : 'Account Title was created.');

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

    public function openEditModal($accountTitleId)
    {
        $accountTitle = AccountTitle::find($accountTitleId);
        $this->accountTitleId = $accountTitleId;

        $this->name = $accountTitle->name;

        $this->isModal = true;
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function confirmDelete($accountTitleId)
    {
        session()->flash('message', 'Account Title was deleted!');

        AccountTitle::find($accountTitleId)->delete();
    }

    public function confirm($accountTitleId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['accountTitleId' => $accountTitleId]);
    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }
    
    public function render()
    {
        $accountTitles = AccountTitle::searchAccountTitles($this->search)->latest()->paginate();

        return view('livewire.account-title.index', compact('accountTitles'));
    }
}

<?php

namespace App\Http\Livewire\Team;

use App\Models\Team;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme  = 'bootstrap';

    public $search;

    public $isModal = false;

    public $teamId;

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
        $this->teamId = '';
    }

    public function store()
    {
        $validated = $this->validate();

        Team::updateOrCreate(['id' => $this->teamId], [
            'name' => $this->name,
        ]);

        session()->flash('message', $this->teamId ? 'Team was updated.' : 'Team was created.');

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

    public function openEditModal($teamId)
    {
        $team = Team::find($teamId);
        $this->teamId = $teamId;

        $this->name = $team->name;

        $this->isModal = true;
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

    public function confirmDelete($teamId)
    {
        session()->flash('message', 'Team was deleted!');

        Team::find($teamId)->delete();
    }

    public function confirm($teamId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['teamId' => $teamId]);
    }

    public function render()
    {
        $teams = Team::searchTeams($this->search)->orderBy('name')->paginate(15);

        return view('livewire.team.index', compact('teams'));
    }
}

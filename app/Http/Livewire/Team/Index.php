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

    public function updateSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $teams = Team::searchTeams($this->search)->orderBy('name')->paginate(15);

        return view('livewire.team.index', compact('teams'));
    }
}

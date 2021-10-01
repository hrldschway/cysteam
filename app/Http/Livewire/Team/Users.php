<?php

namespace App\Http\Livewire\Team;

use App\Models\Team;
use Livewire\Component;
use Livewire\WithPagination;

class Users extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'page' => ['except' => 1],
        'search' => ['except' => ''],
    ];

    public $teamId;

    public $search;

    public function mount($teamId)
    {
        $this->teamId = $teamId;
    }

    public function render()
    {
        $team = Team::find($this->teamId);

        $users = $team->users()->when($this->search, function($query) {
                $query->where('name', 'LIKE', '%' . $this->search . '%');
            })->paginate();
            
        return view('livewire.team.users', compact('team', 'users'));
    }
}

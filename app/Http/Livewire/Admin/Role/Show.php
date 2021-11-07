<?php

namespace App\Http\Livewire\Admin\Role;

use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Permission\Models\Role;

class Show extends Component
{
    use WithPagination;

    protected $paginationTheme  = 'bootstrap';
    
    protected $queryString = [
        'page' => ['except' => 1],
        'search' => ['except' => ''],
    ];

    public $roleId;

    public $search;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount($roleId)
    {
        $this->roleId = $roleId;
    }

    public function render()
    {
        $role = Role::find($this->roleId);

        $permissions = $role->permissions()
                        ->when($this->search, function ($query) {
                            $query->where('name', 'LIKE', '%' . $this->search . '%');
                        })->orderBy('name')
                        ->paginate();

        return view('livewire.admin.role.show', compact('role', 'permissions'));
    }
}

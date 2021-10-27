<?php

namespace App\Http\Livewire\Admin\Permission;

use App\Enums\UserRole;
use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme  = 'bootstrap';

    protected $queryString = [
        'page' => ['except' => 1],
        'search' => ['except' => ''],
    ];

    public $search;
    
    public $selectedRole = 'All';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatedSelectedRole()
    {
        $this->resetPage();
    }

    public function render()
    {
        $permissions = Permission::with('roles')
            ->when($this->search, function ($query) {
                $query->where('name', 'LIKE', '%' . $this->search . '%');
            })->when($this->selectedRole != UserRole::SUPER_ADMIN && $this->selectedRole != 'All', function ($query) {
                $query->whereHas('roles', function ($query) {
                    $query->where('name', $this->selectedRole);
                });
            })->orderBy('name')->paginate();

        $roles = Role::all();

        return view('livewire.admin.permission.index', compact('permissions', 'roles'));
    }
}

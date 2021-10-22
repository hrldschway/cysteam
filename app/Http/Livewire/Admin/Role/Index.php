<?php

namespace App\Http\Livewire\Admin\Role;

use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class Index extends Component
{
    use WithPagination;

    public function render()
    {
        $roles = Role::with('permissions')->with('users')->paginate();

        $permissionsCount = Permission::all()->count();

        return view('livewire.admin.role.index', compact('roles', 'permissionsCount'));
    }
}

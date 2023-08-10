<?php

namespace App\Http\Livewire\User\Roles;

use App\Models\User;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Spatie\Permission\Models\Role;

class Index extends Component
{
    use LivewireAlert;

    public $user;

    public function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'detachRole'
        ];
    }

    public function mount($userId)
    {
        $this->user = User::find($userId);
    }

    public function detach(Role $role)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Detach Role',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'detachRole',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Detach',
            'reverseButtons' => true,
            'data' => ['role' => $role->id]
        ]);
    }

    public function detachRole($data)
    {
        if ($role = Role::find(Arr::get($data, 'data.role'))) {
            $this->user->removeRole($role);

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The role has been detached.',
            ]);
        }
    }

    public function render()
    {
        $userRoles = $this->user->roles;

        return view('livewire.user.roles.index', 
            compact('userRoles'));
    }
}

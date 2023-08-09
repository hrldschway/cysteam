<?php

namespace App\Http\Livewire\User\Roles;

use App\Enums\UserRole;
use Spatie\Permission\Models\Role;
use App\Models\User;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $user;
    public $roleName;

    protected function rules()
    {
        return [
            'roleName' => ['bail', 'required']
        ];
    }

    public function mount($userId)
    {
        $this->user = User::find($userId);
    }

    public function save()
    {
        $this->validate();

        $role = Role::find($this->roleName);
        $this->user->assignRole($role);

        $this->closeModal();
        $this->emitTo('user.roles.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The role was attached successfully.',
        ]);
    }

    public function render()
    {
        $roles = Role::where('name', '!=', UserRole::SUPER_ADMIN)->get();

        return view('livewire.user.roles.form', compact('roles'));
    }
}

<?php

namespace App\Http\Livewire\User;

use App\Models\User;
use Livewire\Component;

class UserDetails extends Component
{
    public $userId;

    protected function getUser(): User
    {
        return User::find($this->userId);
    }

    public function toggleAllowMultipleDevices()
    {
        $user = $this->getUser();
        $user->allow_multiple_device = !$user->allow_multiple_device;
        $user->save();
    }

    public function mount($userId)
    {
        $this->userId = $userId;
    }

    public function render()
    {
        $user = $this->getUser();
        return view('livewire.user.user-details', compact('user'));
    }
}

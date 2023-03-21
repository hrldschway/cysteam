<?php

namespace App\Http\Livewire\User;

use App\Models\User;
use Livewire\Component;

class ChangePassword extends Component
{
    public $user;

    public function mount($userId)
    {
        $this->user = User::find($userId);
    }

    public function render()
    {
        return view('livewire.user.change-password');
    }
}

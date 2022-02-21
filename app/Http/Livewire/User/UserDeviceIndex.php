<?php

namespace App\Http\Livewire\User;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class UserDeviceIndex extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $userId;

    protected function getUser()
    {
        return User::find($this->userId);
    }

    public function getUserDevices()
    {
        $user = $this->getUser();
        return $user->userDevices()->orderBy('state')
            ->orderBy('created_at')->paginate(5);
    }

    public function mount($userId)
    {
        $this->userId = $userId;
    }

    public function render()
    {
        $user = $this->getUser();
        $userDevices = $this->getUserDevices();
        return view('livewire.user.user-device-index', compact('user', 'userDevices'));
    }
}

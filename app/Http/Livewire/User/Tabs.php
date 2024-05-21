<?php

namespace App\Http\Livewire\User;

use App\Models\User;
use Livewire\Component;

class Tabs extends Component
{
    protected $queryString = [
        'userTab' => ['except' => 'roles']
    ];

    public $search;
    public $user;
    public $userTab = 'roles';

    public function mount($userId)
    {
        $this->user = User::find($userId);
    }

    public function changeTabDisplay($value)
    {
        $this->userTab = $value;
    }

    public function render()
    {
        return view('livewire.user.tabs');
    }
}

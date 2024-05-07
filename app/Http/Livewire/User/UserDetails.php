<?php

namespace App\Http\Livewire\User;

use App\Models\User;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class UserDetails extends Component
{
    use LivewireAlert;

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

        $statusMessage = $user->use_cost_of_sales ? 
        "Successfully enabled 'multiple devices'." : 
        "Successfully disabled 'multiple devices'.";

        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function toggleUseCostOfSales()
    {
        $user = $this->getUser();
        $user->use_cost_of_sales = !$user->use_cost_of_sales;
        $user->save();

        $statusMessage = $user->use_cost_of_sales ? 
        "Successfully enabled 'cost of sales'." : 
        "Successfully disabled 'cost of sales'.";

        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function updateUserIsSuspended($userId)
    {
        $user = User::find($userId);
        $user->is_suspended = !$user->is_suspended;
        $user->remember_token = null;
        $user->save();

        if ($user->is_suspended == 1) {
            $statusMessage = 'The user\'s account has been successfully suspended.';
        } else {
            $statusMessage = 'The user\'s account has been successfully unsuspended.';
        }

        $this->emitTo('user.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function mount($userId)
    {
        $this->userId = $userId;
    }

    public function render()
    {
        $user = $this->getUser();

        return view('livewire.user.user-details', 
            compact('user'));
    }
}

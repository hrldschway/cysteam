<?php

namespace App\Http\Livewire\User;

use App\Models\User;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class UserDetails extends Component
{
    use LivewireAlert;

    public $user;

    protected function rules()
    {
        return [
            'user.allow_multiple_device' => ['bail', 'boolean'],
            'user.use_cost_of_sales' => ['bail', 'boolean'],
            'user.is_suspended' => ['bail', 'boolean']
        ];
    }

    public function updatedUserAllowMultipleDevice($value)
    {
        $this->user->allow_multiple_device = $value;
        $this->user->save();

        $statusMessage = $this->user->allow_multiple_device ? 
        "Successfully enabled 'multiple devices'." : 
        "Successfully disabled 'multiple devices'.";

        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function updatedUserUseCostOfSales($value)
    {
        $this->user->use_cost_of_sales = $value;
        $this->user->save();

        $statusMessage = $this->user->use_cost_of_sales ? 
        "Successfully enabled 'cost of sales'." : 
        "Successfully disabled 'cost of sales'.";

        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function updatedUserIsSuspended($value)
    {
        $this->user->is_suspended = $value;
        $this->user->remember_token = null;
        $this->user->save();

        if ($this->user->is_suspended == 1) {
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
        $this->user = User::find($userId);
    }

    public function render()
    {
        return view('livewire.user.user-details');
    }
}

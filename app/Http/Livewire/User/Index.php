<?php

namespace App\Http\Livewire\User;

use App\Models\User;
use App\Traits\CustomWithPagination;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Index extends Component
{
    use CustomWithPagination, LivewireAlert;

    protected $paginationTheme  = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => '']
    ];

    public $search;

    public function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deleteUser',
            'updateUserIsSuspended'
        ];
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }
    
    public function delete(User $user)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete User',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteUser',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['user' => $user->id]
        ]);
    }

    public function deleteUser($data)
    {
        if ($user = User::find(Arr::get($data, 'data.user'))) {
            $user->delete();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The user has been deleted.',
            ]);
        }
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

    public function render()
    {
        $users = User::searchUsers($this->search)
            ->where('is_suspended', false)
            ->orderBy('name')->paginate(15);

        return view('livewire.user.index', 
            compact('users'));
    }
}

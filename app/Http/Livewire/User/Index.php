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

    protected function rules()
    {
        return [
            'name' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'min:6']
        ];
    }

    public function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deleteUser'
        ];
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

    public function render()
    {
        $users = User::searchUsers($this->search)
            ->orderBy('name')->paginate(15);

        return view('livewire.user.index', 
            compact('users'));
    }
}

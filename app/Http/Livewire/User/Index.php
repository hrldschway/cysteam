<?php

namespace App\Http\Livewire\User;

use App\Enums\ManagerCodeUsageType;
use App\Models\ManagerCode;
use App\Models\User;
use App\Traits\CustomWithPagination;
use App\Traits\ManagerCode\GenerateManagerCodeUsageTrait;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Index extends Component
{
    use CustomWithPagination, LivewireAlert, GenerateManagerCodeUsageTrait;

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

    public function confirmSuspendUser(int $userId)
    {
        $user = User::find($userId);
        $this->dispatchBrowserEvent('suspend-user-password-input', compact('user'));
    }

    public function suspendUser(User $user)
    {
        $user->is_suspended = !$user->is_suspended;
        $user->remember_token = null;
        $user->save();
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The user\'s account has been successfully suspended.',
        ]);
    }

    public function validateUserPassword(int $userId, $attributes = [])
    {
        $validator = Validator::make($attributes, [
            'password' => ['required', function ($attr, $value, $fail) {
                if (!Hash::check($value, object_get(auth()->user(), 'password'))) {
                    $fail('Incorrect password. Please try again.');
                }
            }],
        ], [
            'password.required' => 'Enter your password.',
        ]);
        return $validator->errors()->first();
    }

    public function validateManagerCode($userId, $data)
    {
        $user = User::find($userId);

        $managerCode = ManagerCode::where('code', $data['manager_code'])->first();

        // If code does not exist
        if (! $managerCode) {
            return 'Invalid manager code.';
        }

        // If code is already used
        if ($managerCode->is_used) {
            return 'This manager code has already been used.';
        }

        // If code is expired
        if ($managerCode->expires_at <= now()) {
            return 'This manager code has expired.';
        }

        // If everything is valid, proceed with any custom logic
        $this->generateManagerCodeUsage($user, $managerCode, ManagerCodeUsageType::SUSPEND);

        return null; // Validation passed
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

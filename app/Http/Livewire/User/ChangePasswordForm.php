<?php

namespace App\Http\Livewire\User;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class ChangePasswordForm extends ModalComponent
{
    use LivewireAlert;

    public $userId;
    public $isCorrectPassword = false;
    public $old_password, $new_password, $new_password_confirmation;

    public function rules()
    {
        return [
            'old_password' => ['bail', 'required', function ($attr, $value, $fail) {
                if (!Hash::check($value, object_get(auth()->user(), 'password'))) {
                    $fail('The old password is incorrect.');
                }
            }],
            'new_password' => ['required'],
            'new_password_confirmation' => ['required',  function ($attr, $value, $fail) {
                if ($this->new_password != $value) {
                    $fail('The new password and new password confirmation do not match.');
                }
            }]

        ];
    }

    public function mount($userId)
    {
        $this->userId = $userId;
    }

    public function getUser()
    {
        return User::find($this->userId);
    }

    public function confirmPassword()
    {
        $this->validateOnly('old_password');
        if (Hash::check($this->old_password, object_get(auth()->user(), 'password'))) {
            $this->isCorrectPassword = true;
        }
    }

    public function updatedNewPasswordConfirmation()
    {
        $this->validateOnly('new_password_confirmation');
    }

    public function saveNewPassword()
    {
        $this->validate();

        $user = $this->getUser();
        $user->password = Hash::make($this->new_password_confirmation);
        $user->save();

        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The password was successfully changed.',
        ]);

        $this->emit('closeModal');

        return redirect()->route('dashboard');
    }

    public function render()
    {
        return view('livewire.user.change-password-form');
    }
}

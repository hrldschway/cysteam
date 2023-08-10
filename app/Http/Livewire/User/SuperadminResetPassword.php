<?php

namespace App\Http\Livewire\User;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class SuperadminResetPassword extends ModalComponent
{
    use LivewireAlert;

    public $userId;
    public $new_password, $new_password_confirmation;

    public function rules()
    {
        return [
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

    public function updatedNewPasswordConfirmation()
    {
        $this->validateOnly('new_password_confirmation');
    }

    public function save()
    {
        $this->validate();

        $user = $this->getUser();
        $user->password = Hash::make($this->new_password_confirmation);
        $user->save();

        $this->emit('closeModal');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The password was successfully updated.',
        ]);
    }

    public function render()
    {
        return view('livewire.user.superadmin-reset-password');
    }
}

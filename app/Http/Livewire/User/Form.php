<?php

namespace App\Http\Livewire\User;

use App\Models\Salesperson;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $user;
    public $password;

    protected function rules()
    {
        return [
            'user.name' => ['bail', 'required'],
            'user.email' => ['bail', 'required', 'email'],
            'password' => ['bail', 'required', 'min:6'],
        ];
    }

    public function mount($userId = null)
    {
        $this->user = User::findOrNew($userId);
        if ($this->user->id) {
            $this->password = $this->user->password;
        }
    }

    public function save()
    {
        $this->validate();

        $statusMessage = $this->user->id ? 
        'The user was successfully updated.' :
        'The user was successfully created.';
        
        $this->user->password = $this->user->id ? 
        $this->user->password : Hash::make($this->password);
        $this->user->save();

        if (!env('SALESPERSONS_MODULE') && is_null($this->user->salesperson)) {
            $salesperson = new Salesperson();
            $salesperson->user_id = $this->user->id;
            $salesperson->description = 'Salesperson';
            $salesperson->is_salesperson_customers = 1;
            $salesperson->is_salesperson_items = 0;
            $salesperson->save();

            $salesperson->description .= ' ' . $salesperson->id;
            $salesperson->save();
        }

        $this->closeModal();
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
        return view('livewire.user.form');
    }
}

<?php

namespace App\Http\Livewire\ManagerCodes;

use Jantinnerezo\LivewireAlert\LivewireAlert;
use App\Models\ManagerCode;
use Illuminate\Support\Str;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $expiresAt;

    public function save()
    {
        switch ($this->expiresAt) {
            case 'fiveMinutes':
                $expiresAt = now()->addMinutes(5);
                break;
            case 'tenMinutes':
                $expiresAt = now()->addMinutes(10);
                break;
            case 'fifteenMinutes':
                $expiresAt = now()->addMinutes(15);
                break;
            case 'thirtyMinutes':
                $expiresAt = now()->addMinutes(30);
                break;
            case 'oneHour':
                $expiresAt = now()->addHour();
                break;
            default:
                $expiresAt = now()->addMinutes(5);
                break;
        }

        $randomCode = Str::random(6);
        ManagerCode::create([
            'code' => $randomCode, // Generate a random code
            'created_by' => auth()->user()->id,
            'expires_at' => $expiresAt, // Set expiration date to 30 days from now
        ]);

        $this->closeModal();
        $this->emitTo('manager-codes.index', 'refresh');
         $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'Manager code generated successfully.',
        ]);
    }

    public function render()
    {
        return view('livewire.manager-codes.form');
    }
}

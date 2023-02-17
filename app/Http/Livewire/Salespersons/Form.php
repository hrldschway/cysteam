<?php

namespace App\Http\Livewire\Salespersons;

use App\Models\Salesperson;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $salesperson;

    protected function rules()
    {
        return [
            'salesperson.user_id' => ['bail', 'required', 'exists:users,id'],
            'salesperson.description' => ['bail', 'nullable']
        ];
    }

    public function mount($salespersonId = null)
    {
        $this->salesperson = Salesperson::findOrNew($salespersonId);
    }

    public function save()
    {
        $this->validate();

        $statusMessage = 'The salesperson has been created.';
        if ($this->salesperson->id) {
            $statusMessage = 'The salesperson has been updated.';
        }

        $this->salesperson->user_id = $this->salesperson->user_id;
        $this->salesperson->description = $this->salesperson->description;
        $this->salesperson->save();

        $this->closeModal();
        $this->emitTo('salespersons.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function render()
    {
        return view('livewire.salespersons.form');
    }
}

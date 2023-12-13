<?php

namespace App\Http\Livewire\Shelves;

use App\Models\Shelve;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $shelve;

    protected function rules()
    {
        return [
            'shelve.name' => ['bail', 'required']
        ];
    }

    public function mount($shelveId = null)
    {
        $this->shelve = Shelve::findOrNew($shelveId);
    }

    public function save()
    {
        $this->validate();

        $statusMessage = $this->shelve->id ?
        'The shelf was successfully updated.' :
        'The shelf was successfully created.';

        $this->shelve->save();

        $this->closeModal();
        $this->emitTo('shelves.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function render()
    {
        return view('livewire.shelves.form');
    }
}

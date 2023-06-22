<?php

namespace App\Http\Livewire\Municipality;

use App\Models\Municipality;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $municipality;

    public function rules()
    {
        return [
            'municipality.name' => ['bail', 'required']
        ];
    }

    public function mount($municipalityId = null)
    {
        $this->municipality = Municipality::findOrNew($municipalityId);
    }

    public function save()
    {
        $this->validate();

        $statusMessage = $this->municipality->id ?
        'The municipality was successfully updated.' :
        'The municipality was successfully created.';

        $this->municipality->name = $this->municipality->name;
        $this->municipality->save();

        $this->closeModal();
        $this->emitTo('municipality.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function render()
    {
        return view('livewire.municipality.form');
    }
}

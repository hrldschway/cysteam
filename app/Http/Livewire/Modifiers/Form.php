<?php

namespace App\Http\Livewire\Modifiers;

use App\Models\Modifier;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $modifier;

    protected function rules()
    {
        return [
            'modifier.name' => ['bail', 'required']
        ];
    }

    public function mount($modifierId = null)
    {
        $this->modifier = Modifier::findOrNew($modifierId);
    }

    public function save()
    {
        $this->validate();

        $statusMessage = $this->modifier->id
            ? 'The modifier was successfully updated.'
            : 'The modifier was successfully created.';

        $this->modifier->save();

        $this->closeModal();
        $this->emitTo('modifiers.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function render()
    {
        return view('livewire.modifiers.form');
    }
}

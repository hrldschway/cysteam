<?php

namespace App\Http\Livewire\ClaimType;

use App\Models\ClaimType;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $claimType;

    protected function rules()
    {
        return [
            'claimType.title' => ['bail', 'required'],
            'claimType.description' => ['bail', 'nullable']
        ];
    }

    public function mount($claimTypeId = null)
    {
        $this->claimType = ClaimType::findOrNew($claimTypeId);
    }

    public function save()
    {
        $this->validate();

        $statusMessage = $this->claimType->id ?
        'The claim type was successfully updated.' :
        'The claim type was successfully created.';

        $this->claimType->save();

        $this->closeModal();
        $this->emitTo('claim-type.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function render()
    {
        return view('livewire.claim-type.form');
    }
}

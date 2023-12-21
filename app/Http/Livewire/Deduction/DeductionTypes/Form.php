<?php

namespace App\Http\Livewire\Deduction\DeductionTypes;

use App\Models\DeductionType;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $deductionType;

    protected function rules()
    {
        return [
            'deductionType.title' => ['bail', 'required']
        ];
    }

    public function mount($deductionTypeId = null)
    {
        $this->deductionType = DeductionType::findOrNew($deductionTypeId);
    }

    public function save()
    {
        $this->validate();

        $statusMessage = $this->deductionType->id
            ? 'The deduction type was successfully updated.'
            : 'The deduction type was successfully created.';

        $this->deductionType->save();

        $this->closeModal();
        $this->emitTo('deduction.deduction-types.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function render()
    {
        return view('livewire.deduction.deduction-types.form');
    }
}

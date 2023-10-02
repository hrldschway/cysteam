<?php

namespace App\Http\Livewire\Variant;

use App\Models\Variant;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;
    
    public $variant;

    protected function rules()
    {
        return [
            'variant.name' => ['bail', 'required'],
            'variant.acronym' => ['bail', 'required']
        ];
    }

    public function mount($variantId = null)
    {
        $this->variant = Variant::findOrNew($variantId);
    }

    public function save()
    {
        $this->validate();

        $statusMessage = $this->variant->id ?
        'The variant was successfully updated.' :
        'The variant was successfully created.';

        $this->variant->save();

        $this->closeModal();
        $this->emitTo('variant.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);

    }

    public function render()
    {
        return view('livewire.variant.form');
    }
}

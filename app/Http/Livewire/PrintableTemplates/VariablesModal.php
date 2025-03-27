<?php

namespace App\Http\Livewire\PrintableTemplates;

use Livewire\Component;

class VariablesModal extends Component
{
    public $isOpen = false;

    protected $listeners = [
        'openVariableModal' => 'openModal'
    ];

    public function openModal()
    {
        $this->isOpen = true;
    }

    public function closeModal()
    {
        $this->isOpen = false;
        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.printable-templates.variables-modal');
    }
}

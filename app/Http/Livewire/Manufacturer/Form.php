<?php

namespace App\Http\Livewire\Manufacturer;

use App\Models\Manufacturer;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;
    
    public $manufacturer;

    protected function rules()
    {
        return [
            'manufacturer.name' => ['bail', 'required', 'unique:manufacturers,name']
        ];
    }

    public function mount($manufacturerId = null)
    {
        $this->manufacturer = Manufacturer::findOrNew($manufacturerId);
    }

    public function save()
    {
        $this->validate();

        $statusMessage = $this->manufacturer->id ?
        'The manufacturer was successfully updated.' :
        'The manufacturer was successfully created.';

        $this->manufacturer->save();

        $this->closeModal();
        $this->emitTo('manufacturer.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);

    }

    public function render()
    {
        return view('livewire.manufacturer.form');
    }
}

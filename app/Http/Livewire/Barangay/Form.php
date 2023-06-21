<?php

namespace App\Http\Livewire\Barangay;

use App\Models\Barangay;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $barangay;
    public $municipalityName;

    public function rules()
    {
        return [
            'barangay.municipality_id' => ['bail', 'required', 'exists:municipalities,id'],
            'barangay.name' => ['bail', 'required']
        ];
    }

    public function mount($barangayId = null)
    {
        $this->barangay = Barangay::findOrNew($barangayId);

        if ($this->barangay->id) {
            $this->municipalityName = $this->barangay->municipality->name;
        }
    }

    public function save()
    {
        $this->validate();

        $statusMessage = $this->barangay->id ?
        'The barangay was successfully updated.' :
        'The barangay was successfully created.';

        $this->barangay->municipality_id = $this->barangay->municipality_id;
        $this->barangay->name = $this->barangay->name;
        $this->barangay->save();

        $this->closeModal();
        $this->emitTo('barangay.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);

    }

    public function render()
    {
        return view('livewire.barangay.form');
    }
}

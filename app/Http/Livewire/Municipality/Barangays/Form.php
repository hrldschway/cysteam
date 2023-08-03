<?php

namespace App\Http\Livewire\Municipality\Barangays;

use App\Models\Barangay;
use App\Models\Municipality;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $barangay;
    public $municipality;

    public function rules()
    {
        return [
            'barangay.name' => ['bail', 'required']
        ];
    }

    public function mount($municipalityId, $barangayId = null)
    {
        $this->barangay = Barangay::findOrNew($barangayId);
        $this->municipality = Municipality::find($municipalityId);
    }

    public function save()
    {
        $this->validate();

        $statusMessage = $this->barangay->id ?
        'The barangay was successfully updated.' :
        'The barangay was successfully created.';

        $this->barangay->municipality_id = $this->municipality->id;
        $this->barangay->name = $this->barangay->name;
        $this->barangay->save();

        $this->closeModal();
        $this->emitTo('municipality.barangays.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function render()
    {
        return view('livewire.municipality.barangays.form');
    }
}

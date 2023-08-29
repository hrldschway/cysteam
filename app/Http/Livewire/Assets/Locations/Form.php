<?php

namespace App\Http\Livewire\Assets\Locations;

use App\Models\AssetLocation;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;
    
    public $assetLocation;
    public $departmentName;

    protected function rules()
    {
        return [
            'assetLocation.name' => ['bail', 'required'],
            'assetLocation.description' => ['bail', 'required'],
            'assetLocation.department_id' => ['bail', 'nullable', 'exists:departments,id'],
        ];
    }

    public function mount($assetLocationId = null)
    {
        $this->assetLocation = AssetLocation::findOrNew($assetLocationId);

        if ($this->assetLocation->id && $this->assetLocation->department) {
            $this->departmentName = $this->assetLocation->department->name;
        }
    }

    public function save()
    {
        $this->validate();

        $statusMessage = $this->assetLocation->id ?
        'The asset location was successfully updated.' :
        'The asset location was successfully created.';

        $this->assetLocation->save();

        $this->closeModal();
        $this->emitTo('assets.locations.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);

    }

    public function render()
    {
        return view('livewire.assets.locations.form');
    }
}

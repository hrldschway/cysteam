<?php

namespace App\Http\Livewire\Areas;

use App\Models\Area;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $area;

    protected function rules()
    {
        return ['area.name' => ['bail', 'required']];
    }

    public function mount($areaId = null)
    {
        $this->area = Area::findOrNew($areaId);
    }

    public function save()
    {
        $this->validate();

        $statusMessage = 'Area has been created.';
        if ($this->area->id) {
            $statusMessage = 'Area has been updated.';
        }

        $this->area->name = $this->area->name;
        $this->area->save();

        $this->closeModal();
        $this->emitTo('areas.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function render()
    {
        return view('livewire.areas.form');
    }
}

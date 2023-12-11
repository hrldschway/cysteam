<?php

namespace App\Http\Livewire\Warehouse;

use App\Models\Warehouse;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $warehouse;

    protected function rules()
    {
        return [
            'warehouse.name' => ['bail', 'required']
        ];
    }

    public function mount($warehouseId = null)
    {
        $this->warehouse = Warehouse::findOrNew($warehouseId);
    }

    public function save()
    {
        $this->validate();

        $statusMessage = $this->warehouse->id ?
        'The warehouse was successfully updated.' :
        'The warehouse was successfully created.';

        $this->warehouse->save();

        $this->closeModal();
        $this->emitTo('warehouse.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function render()
    {
        return view('livewire.warehouse.form');
    }
}

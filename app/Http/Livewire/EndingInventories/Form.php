<?php

namespace App\Http\Livewire\EndingInventories;

use App\Models\EndingInventory;
use Carbon\Carbon;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $endingInventory;

    protected function rules()
    {
        return [
            'endingInventory.requested_at' => ['bail', 'required', 'date'],
            'endingInventory.description' => ['bail', 'nullable']
        ];
    }

    public function mount($endingInventoryId = null)
    {
        $this->endingInventory = EndingInventory::findOrNew($endingInventoryId);
    }

    public function create()
    {
        $this->validate();

        $this->endingInventory->requested_at = Carbon::parse($this->endingInventory->requested_at)->format('Y-m-d');
        $this->endingInventory->user_id = auth()->user()->id;
        $this->endingInventory->save();

        $this->closeModal();
        $this->emitTo('ending-inventories.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The ending inventory was successfully created.',
        ]);
    }

    public function render()
    {
        return view('livewire.ending-inventories.form');
    }
}

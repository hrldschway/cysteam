<?php

namespace App\Http\Livewire\Item\Manufacturers;

use App\Models\Item;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $item;
    public $selectedManufacturer;

    protected function rules()
    {
        return [
            'selectedManufacturer' => ['bail', 'required', 'exists:manufacturers,id']
        ];
    }

    public function mount($itemId)
    {
        $this->item = Item::find($itemId);
    }

    public function attach()
    {
        $this->validate();

        $this->item->manufacturers()->attach($this->selectedManufacturer);

        $this->closeModal();
        $this->emitTo('item.manufacturers.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The manufacturer was successfully attached.',
        ]);
    }

    public function render()
    {
        return view('livewire.item.manufacturers.form');
    }
}

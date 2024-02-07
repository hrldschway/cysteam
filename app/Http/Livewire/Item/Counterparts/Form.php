<?php

namespace App\Http\Livewire\Item\Counterparts;

use App\Models\Item;
use App\Models\ItemCounterpart;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $item;
    public $counterpartId;

    protected function rules()
    {
        return [
            'counterpartId' => ['bail', 'required', 'exists:items,id']
        ];
    }

    public function mount($itemId)
    {
        $this->item = Item::find($itemId);
    }

    public function attachSize()
    {
        $this->validate();

        $itemCounterpart = new ItemCounterpart();
        $itemCounterpart->counterpart_id = $this->counterpartId;
        $itemCounterpart->item_id = $this->item->id;
        $itemCounterpart->save();
        
        $this->closeModal();
        $this->emitTo('item.counterparts.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The item counterpart was successfully attached.',
        ]);
    }

    public function render()
    {
        return view('livewire.item.counterparts.form');
    }
}

<?php

namespace App\Http\Livewire\Item\Sizes;

use App\Models\Item;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Create extends ModalComponent
{
    use LivewireAlert;

    public $item;
    public $sizeId;

    protected function rules()
    {
        return [
            'sizeId' => ['bail', 'required', 'exists:sizes,id']
        ];
    }

    public function mount($itemId)
    {
        $this->item = Item::find($itemId);
    }

    public function attachSize()
    {
        $this->validate();

        $this->item->sizes()->attach($this->sizeId); 
        
        $this->closeModal();
        $this->emitTo('item.sizes.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The size was successfully attached.',
        ]);
    }

    public function render()
    {
        return view('livewire.item.sizes.create');
    }
}

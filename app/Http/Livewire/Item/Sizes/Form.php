<?php

namespace App\Http\Livewire\Item\Sizes;

use App\Models\Item;
use App\Traits\CustomWithPagination;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert, CustomWithPagination;

    protected $paginationTheme = 'bootstrap';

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
        $this->emitTo('items.sizes', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The size was successfully attached.',
        ]);
    }

    public function render()
    {
        $itemSizes = $this->item->sizes()->orderByDesc('id')->paginate(5);

        return view('livewire.item.sizes.form', compact('itemSizes'));
    }
}

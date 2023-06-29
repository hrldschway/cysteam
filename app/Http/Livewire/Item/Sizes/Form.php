<?php

namespace App\Http\Livewire\Item\Sizes;

use App\Models\Item;
use App\Models\Size;
use App\Traits\CustomWithPagination;
use Illuminate\Support\Arr;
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

    public function getListeners()
    {
        return [
            'detachSize'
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

    public function detach(Size $size)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Detach Size',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'detachSize',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Detach',
            'reverseButtons' => true,
            'data' => ['size' => $size->id]
        ]);
    }

    public function detachSize($data)
    {
        if ($size = Size::find(Arr::get($data, 'data.size'))) {

            $this->item->sizes()->detach($size->id);

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The size was successfully detached.',
            ]);
        }
    }

    public function render()
    {
        $itemSizes = $this->item->sizes()->orderByDesc('id')->paginate(5);

        return view('livewire.item.sizes.form', compact('itemSizes'));
    }
}

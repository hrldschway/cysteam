<?php

namespace App\Http\Livewire\Item\Forms;

use App\Models\Item;
use Illuminate\Validation\Rule;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class UpdateName extends ModalComponent
{
    use LivewireAlert;

    public $item;

    protected function rules()
    {
        return [
            'item.name' => ['required', Rule::unique('items', 'name')->ignore($this->item->id)],
        ];
    }

    public function mount($itemId)
    {
        $this->item = Item::find($itemId);
    }

    public function update()
    {
        $this->validate();

        $this->item->save();
        
        $this->closeModal();
        $this->emitTo('item.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The item name was successfully updated.',
        ]);
    }

    public function render()
    {
        return view('livewire.item.forms.update-name');
    }
}

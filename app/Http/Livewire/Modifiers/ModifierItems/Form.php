<?php

namespace App\Http\Livewire\Modifiers\ModifierItems;

use App\Models\Modifier;
use App\Models\ModifierItem;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $modifier;
    public $modifierItem;
    public $itemName;

    protected function rules()
    {
        return [
            'modifierItem.item_id' => ['bail', 'required', 'exists:items,id'],
            'modifierItem.quantity' => ['bail', 'required', 'numeric', 'gt:0'],
            'modifierItem.price' => ['bail', 'required', 'numeric', 'gt:0'],
        ];
    }

    public function mount($modifierId, $modifierItemId = null)
    {
        $this->modifier = Modifier::find($modifierId);
        $this->modifierItem = ModifierItem::findOrNew($modifierItemId);

        if ($this->modifierItem->id) {
            $this->itemName = $this->modifierItem->item->name;
        }
    }

    public function save()
    {
        $this->validate();

        $statusMessage = $this->modifierItem->id
            ? 'The modifier item was successfully updated.'
            : 'The modifier item was successfully created.';

        $this->modifierItem->modifier_id = $this->modifier->id;
        $this->modifierItem->save();

        $this->closeModal();
        $this->emitTo('modifiers.modifier-items.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function render()
    {
        return view('livewire.modifiers.modifier-items.form');
    }
}

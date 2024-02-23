<?php

namespace App\Http\Livewire\Item\Variants;

use App\Models\Item;
use App\Models\ItemIngredient;
use App\Models\ItemVariant;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $item;
    public $itemVariant;
    public $selectedVariant;
    public $itemVariantName;

    protected function rules()
    {
        return [
            'itemVariant.variant_id' => ['bail', 'required'],
            'itemVariant.price' => ['bail','numeric', 'required', 'gt:0'],
        ];
    }

    public function mount($itemId, $itemVariantId = null)
    {
        $this->item = Item::find($itemId);
        $this->itemVariant = ItemVariant::findOrNew($itemVariantId);

        if ($this->itemVariant->id) {
            $this->itemVariantName = $this->itemVariant->variant->name;
        }
    }

    public function save()
    {
        $this->validate();

        $statusMessage = $this->itemVariant->id ?
        'The item variant was successfully updated.' :
        'The item variant was successfully created.';

        if ($this->selectedVariant && !$this->itemVariant->id) {
            $this->itemVariant->item_id = $this->item->id;
            $this->itemVariant->save();
            $selectedItemVariant = ItemVariant::find($this->selectedVariant);

            foreach ($selectedItemVariant->itemIngredients as $ingredient) {
                $itemIngredient = new ItemIngredient($ingredient->getOriginal());
                $itemIngredient->item_variant_id = $this->itemVariant->id;
                $itemIngredient->save();
            }
        } else {
            $this->itemVariant->item_id = $this->item->id;
            $this->itemVariant->save();
        }

        $this->closeModal();
        $this->emitTo('item.variants.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function render()
    {
        $itemVariants = $this->item->itemVariants;

        return view('livewire.item.variants.form', 
            compact('itemVariants'));
    }
}

<?php

namespace App\Http\Livewire\FloatingInventories;

use App\Models\FloatingInventory;
use App\Traits\CartItemUpdateCostTrait;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class UpdateCostForm extends ModalComponent
{
    use LivewireAlert, CartItemUpdateCostTrait;

    public $floatingInventory;
    public $cost;

    protected function rules()
    {
        return [
            'cost' => ['bail', 'required', 'numeric']
        ];
    }

    public function mount($floatingInventoryId)
    {
        $this->floatingInventory = FloatingInventory::find($floatingInventoryId);

        $this->cost = $this->floatingInventory->cartItem->cost;
    }

    public function update()
    {
        $this->validate();

        $request = request();

        $cartItem = $this->floatingInventory->cartItem;

        if ($this->floatingInventory->is_item_ingredient) {
            $this->updateItemIngredientCost($request, $cartItem, $this->floatingInventory->item);
            
            $message = $this->floatingInventory->item->name_with_brand . ' for ' . $cartItem->item->name_with_brand;
        } elseif ($this->floatingInventory->is_modifier_item) {
            $this->updateModifierItemCost($request, $cartItem, $this->floatingInventory->item);

            $message = $this->floatingInventory->item->name_with_brand . ' for ' . $cartItem->item->name_with_brand . ' add ons';
        } else {
            $this->updateItemCost($this->cost, $cartItem);
            $message = $cartItem->item->name_with_brand;
        }

        $statusMessage = 'The cost of ' . $message
            . ' of cart ' . $cartItem->cart->reference_number . ' was updated!';

        $this->closeModal();
        $this->emitTo('floating-inventories.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function render()
    {
        return view('livewire.floating-inventories.update-cost-form');
    }
}

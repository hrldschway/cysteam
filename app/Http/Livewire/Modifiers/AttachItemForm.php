<?php

namespace App\Http\Livewire\Modifiers;

use App\Enums\ItemType;
use App\Models\Category;
use App\Models\Modifier;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class AttachItemForm extends ModalComponent
{
    use LivewireAlert;

    public $modifierId;
    public $categoryId;
    public $isUpdate;

    protected function getRules()
    {
        return [
            'modifierId' => ['bail', 'required', 'exists:modifiers,id'],
            'categoryId' => ['bail', 'required', 'exists:categories,id']
        ]; 
    }

    public function attach()
    {
        $this->validate();
        
        $modifier = Modifier::find($this->modifierId);
        $category = Category::find($this->categoryId);

        $items = $category->items()
            ->where('item_type', ItemType::SERVICES)
            ->whereDoesntHave('modifiers', function ($query) use ($modifier) {
                $query->where('id', $modifier->id);
            })->get();

        if ($items->isEmpty()) {
            $this->alert('warning', '', [
                'position' => 'center',
                'timer' => null,
                'toast' => false,
                'confirmButtonText' => 'Okay',
                'showConfirmButton' => true,
                'text' => 'The items were already attached.',
            ]);
        } else {
            foreach ($items as $item) {
                $item->modifiers()->attach($modifier);
            }

            $this->closeModal();
            $this->emitTo('modifiers.index', 'refresh');
            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The items were successfully attached.',
            ]);
        }
    }

    public function render()
    {
        return view('livewire.modifiers.attach-item-form');
    }
}

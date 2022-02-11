<?php

namespace App\Http\Livewire\Item;

use App\Models\Item;
use App\Models\ItemIngredient;
use App\Models\ItemVariant;
use App\Models\Variant;
use Livewire\Component;

class Variants extends Component
{
    public $itemId;

    public $search;

    public $isModal = false;

    public $itemVariantId;

    public $variant_id, $price, $item_id;

    public $variants;

    public $selectedVariant;

    protected function rules()
    {
        return [
            'variant_id' => ['bail', 'required'],
            'price' => ['bail','numeric', 'nullable'],
            'item_id' => ['bail', 'required'],
        ];
    }

    protected $validationAttributes = [
        'variant_id' => 'variant',
    ];

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    private function resetForm()
    {
        $this->reset([
            'variant_id',
            'price',
            'item_id',
            'selectedVariant',
            'variants',
            'itemVariantId'
        ]);
    }

    public function getVariants()
    {
        $this->dispatchBrowserEvent('load-variants');
    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->getVariants();
        $this->isModal = true;
    }

    public function closeCreateModal()
    {
        $this->isModal = false;
        $this->resetForm();
    }

    public function openEditModal($itemVariantId)
    {
        $itemVariant = ItemVariant::find($itemVariantId);
        $this->itemVariantId = $itemVariantId;

        $this->variant_id = $itemVariant->variant_id;
        $this->price = $itemVariant->price;
        $this->item_id = $itemVariant->item_id;

        $variant = Variant::find($itemVariant->variant->id);
        $this->selectedVariant = $variant->name;

        $this->isModal = true;
    }

    public function store()
    {
        $validated = $this->validate();

        $variant = Variant::find($this->itemVariant->variant_id);

        $itemVariant = ItemVariant::find($this->itemVariantId);
        $itemVariant->item_id = $this->item_id;
        $itemVariant->variant_id = $this->variant_id;
        $itemVariant->price = $this->price ? $this->price : $variant->price;;
        $itemVariant->save();

        if ($this->selectedVariant) {
            $itemVariant = ItemVariant::find($this->selectedVariant);
            
            foreach ($itemVariant->itemIngredients as $ingredient) {
                $itemIngredient = new ItemIngredient($ingredient->getOriginal());
                $itemIngredient->item_variant_id = $this->itemVariant->id;
                $itemIngredient->save();
            }
        }

        session()->flash('message', $this->itemVariantId ? 'Item Variant was updated.' : 'Item Variant was created.');

        $this->closeCreateModal();
    }

    public function confirmDelete($itemVariantId)
    {
        session()->flash('message', 'Employee Benefit was deleted!');

        ItemVariant::find($itemVariantId)->delete();
    }

    public function confirmDeleteItemVariant($itemVariantId)
    {
        $this->dispatchBrowserEvent('swal:confirmDeleteItemVariant', ['itemVariantId' => $itemVariantId]);
    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function mount($itemId = null) {
        $this->itemId = $itemId;
    }

    public function render()
    {
        $item = Item::find($this->itemId);

        $itemVariants = $item->itemVariants()->where('item_id', $item->id)
            ->when($this->search, function($query) {
                $query->whereHas('variant', function ($query) {
                    $query->where('name', 'LIKE', '%' . $this->search . '%');
                });
            })->paginate();

        return view('livewire.item.variants', compact('itemVariants', 'item'));
    }
}

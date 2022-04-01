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

    public $displayVariant;
    public $isButtonEnabled = true;

    protected function rules()
    {
        return [
            'variant_id' => ['bail', 'required'],
            'price' => ['bail','numeric', 'required', 'gt:0'],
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
            'itemVariantId',
            'isButtonEnabled',
        ]);
    }

    public function getVariants()
    {
        $this->dispatchBrowserEvent('load-variants');
    }

    public function renderItemVariantOptions(Item $item)
    {
        $this->itemVariantOptions = $item->itemVariants()->whereHas('itemIngredients')->get();
        $this->dispatchBrowserEvent('render-item-variant-options');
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

        if ($this->variant_id) {
            $this->dispatchBrowserEvent('reset-selected-variant');
        }

        if ($this->selectedVariant) {
            $this->dispatchBrowserEvent('reset-selected-variant-to-duplicate');
        }
    }

    public function openEditModal($itemVariantId)
    {
        $this->reset('isButtonEnabled');
        
        $itemVariant = ItemVariant::find($itemVariantId);
        $this->itemVariantId = $itemVariantId;
        
        $this->item_id = $itemVariant->item_id;
        $this->variant_id = $itemVariant->variant_id;
        $this->price = $itemVariant->price;

        $variant = Variant::find($itemVariant->variant->id);
        $this->displayVariant = $variant->name;

        $this->isModal = true;
    }

    public function store()
    {
        $validated = $this->validate();
        
        if (!$this->isButtonEnabled) {
            return;
        }

        $itemVariant = ItemVariant::updateOrCreate(['id' => $this->itemVariantId], [
            'item_id' => $this->itemId,
            'variant_id' => $validated['variant_id'],
            'price' => $validated['price'],
        ]);

        if ($this->selectedVariant && !$this->itemVariantId) {
            $selectedItemVariant = ItemVariant::find($this->selectedVariant);

            foreach ($selectedItemVariant->itemIngredients as $ingredient) {
                $itemIngredient = new ItemIngredient($ingredient->getOriginal());
                $itemIngredient->item_variant_id = $itemVariant->id;
                $itemIngredient->save();
            }
        }

        session()->flash('message', $this->itemVariantId ? 'Item Variant was updated.' : 'Item Variant was created.');
        
        $this->isButtonEnabled = false;

        $this->closeCreateModal();
    }

    public function confirmDelete($itemVariantId)
    {
        session()->flash('message', 'Item Variant was deleted!');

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

    public function mount($itemId = null)
    {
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

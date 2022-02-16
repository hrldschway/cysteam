<?php

namespace App\Http\Livewire\ItemIngredients;

use App\Enums\UnitOfMeasurement;
use App\Models\Item;
use App\Models\ItemIngredient;
use App\Models\ItemVariant;
use BenSampo\Enum\Rules\EnumValue;
use Livewire\Component;
use Livewire\WithPagination;

class Show extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';
    
    public $itemId;

    public $itemVariantId;

    public $search;

    public $isModal = false;
    public $itemIngredientId;
    public $item_variant_id, $ingredient_id, $quantity, $cost, $unit_of_measurement;
    public $selectedIngredient;
    public $selectedUnitOfMeasurement;
    public $ingredients;

    protected function rules()
    {
        return [
            'item_variant_id' => ['bail', 'required'],
            'ingredient_id' => ['bail', 'required'],
            'quantity' => ['bail', 'required', 'numeric', 'gt:0'],
            'cost' => ['bail', 'numeric', 'nullable', 'gt:0'],
            'unit_of_measurement' => ['bail', 'required', new EnumValue(UnitOfMeasurement::class)],
        ];
    }

    protected $validationAttributes = [
        'ingredient_id' => 'ingredient',
    ];

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    private function resetForm()
    {
        $this->reset([
            'item_variant_id',
            'ingredient_id',
            'quantity',
            'cost',
            'unit_of_measurement',
            'selectedIngredient',
            'ingredients',
            'selectedUnitOfMeasurement'

        ]);
    }

    public function getIngredients()
    {
        $this->dispatchBrowserEvent('load-ingredients');
    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->getIngredients();

        $this->isModal = true;
    }

    public function closeCreateModal()
    {
        $this->isModal = false;
        $this->resetForm();
    }

    public function openEditModal($itemIngredientId)
    {
        $itemIngredient = ItemIngredient::find($itemIngredientId);
        $this->$itemIngredientId = $itemIngredientId;
        
        $this->item_variant_id = $itemIngredient->item_variant_id;
        $this->ingredient_id = $itemIngredient->ingredient_id;
        $this->quantity = $itemIngredient->quantity;
        $this->cost = $itemIngredient->cost;
        $this->unit_of_measurement = $itemIngredient->unit_of_measurement;

        $ingredient = Item::find($itemIngredient->ingredient->item->id);
        $this->selectedIngredient = $ingredient->name;

        $this->isModal = true;
    }

    public function store(ItemVariant $itemVariant)
    {
        $validated = $this->validate();

        dd($this->validate());
        $itemIngredient = ItemIngredient::updateOrCreate(['id' => $this->itemIngredientId], [
            'item_variant_id' => $this->itemVariantId,
            'ingredient_id' => $validated['ingredient_id'],
            'quantity' => $validated['quantity'],
            'cost' => $validated['cost'],
            'unit_of_measurement' => $validated['unit_of_measurement']
        ]);

        $ingredient = $itemIngredient->ingredient;
        $ingredient->is_display_pos = false; 
        $ingredient->save();

        $this->calculateItemVariantCost($itemVariant);

        session()->flash('message', $this->itemIngredientId ? 'Item Ingredient was updated.' : 'Item Ingredient was created.');

        $this->closeCreateModal();
    }

    public function confirmDelete($itemIngredientId)
    {
        session()->flash('message', 'Item Ingredient was deleted!');

        ItemIngredient::find($itemIngredientId)->delete();
    }

    public function confirmDeleteItemVariant($itemIngredientId)
    {
        $this->dispatchBrowserEvent('swal:confirmDeleteItemVariant', ['itemIngredientId' => $itemIngredientId]);
    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }

    protected function calculateItemVariantCost(ItemVariant $itemVariant)
    {
        $totalCost = 0;

        if ($itemVariant->itemIngredients->isNotEmpty()) {
            foreach($itemVariant->itemIngredients as $itemIngredient) {
                $totalCost += $itemIngredient->cost ?? 0;
            }
        }

        $itemVariant->cost = $totalCost;
        $itemVariant->save();
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount($itemId, $itemVariantId)
    {
        $this->itemId = $itemId;
        $this->itemVariantId = $itemVariantId;
    }

    public function render()
    {
        $item = Item::find($this->itemId);
        $itemVariant = ItemVariant::find($this->itemVariantId);

        $itemIngredients = ItemIngredient::where('item_variant_id', $itemVariant->id)
            ->when($this->search, function ($query) {
                $query->whereHas('ingredient', function ($query) {
                    $query->where('name', 'LIKE', '%' . $this->search . '%');
                });
            })->paginate(15);
        
        $this->unitOfMeasurements = UnitOfMeasurement::getValues();

        return view('livewire.item-ingredients.show', compact('item', 'itemVariant', 'itemIngredients'));
    }
}

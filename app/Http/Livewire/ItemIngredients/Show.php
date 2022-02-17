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
    public $ingredient_id, $quantity, $cost, $unit_of_measurement;
    public $selectedIngredient;
    public $unitOfMeasurements;

    protected function rules()
    {
        return [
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
            'ingredient_id',
            'quantity',
            'cost',
            'unit_of_measurement',
        ]);
    }

    public function loadIngredients()
    {
        $this->dispatchBrowserEvent('load-ingredients');
    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->loadIngredients();

        $this->isModal = true;
    }

    public function closeCreateModal()
    {
        $this->resetForm();
        $this->dispatchBrowserEvent('reset-select');
        $this->isModal = false;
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

        $ingredient = Item::find($itemIngredient->item->id);
        $this->selectedIngredient = $ingredient->name;

        $this->isModal = true;
    }

    public function store()
    {
        $validated = $this->validate();

        $itemIngredient = ItemIngredient::updateOrCreate([
            'id' => $this->itemIngredientId,
            'item_variant_id' => $this->itemVariantId,
        ]);

        $itemIngredient->fill($validated);
        $itemIngredient->save();

        $ingredient = $itemIngredient->ingredient;
        $ingredient->is_display_pos = false; 
        $ingredient->save();

        $this->calculateItemVariantCost($itemIngredient->itemVariant);

        session()->flash('message', $this->itemIngredientId ? 'Item Variant was updated.' : 'Item Variant was created.');

        $this->closeCreateModal();
    }

    public function confirmDelete($itemIngredientId)
    {
        session()->flash('message', 'Item Ingredient was deleted!');

        ItemIngredient::find($itemIngredientId)->delete();
    }

    public function confirmDeleteItemIngredient($itemIngredientId)
    {
        $this->dispatchBrowserEvent('swal:confirmDeleteItemIngredient', ['itemIngredientId' => $itemIngredientId]);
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
    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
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

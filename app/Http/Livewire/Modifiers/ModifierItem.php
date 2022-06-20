<?php

namespace App\Http\Livewire\Modifiers;

use App\Models\Item;
use App\Models\Modifier;
use App\Models\ModifierItem as ModelsModifierItem;
use Livewire\Component;
use Livewire\WithPagination;

class ModifierItem extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'page' => ['except' => 1],
        'search' => ['except' => ''],
    ];

    public $modifierId;

    public $search;

    public $isModal = false;

    public $modifierItemId;

    public $selectedItem;

    public $items;

    public $modifier_id, $item_id, $quantity, $price;

    protected function rules()
    {       
        return [
            'item_id' => ['bail',
                 'required',
                 'exists:items,id',
                 function ($attribute, $value, $fail) {
                     $exists = ModelsModifierItem::where('item_id', $this->item_id)
                         ->where('modifier_id', $this->modifierId)
                         ->where('id', '!=', $this->modifierItemId)
                         ->exists();
                     if ($exists) $fail('The item is already selected.');
                 }    
            ],
            'quantity' => ['bail', 'required', 'numeric', 'gt:0'],
            'price' => ['bail', 'required', 'numeric', 'gt:0']
        ];
    }

    protected $validationAttributes = [
        'item_id' => 'item'
    ];

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    private function resetForm()
    {
        $this->reset([
            'item_id',
            'quantity',
            'price',
            'selectedItem',
            'modifierItemId',
            'items'
        ]);
    }

    public function getItems()
    {
        $this->dispatchBrowserEvent('load-items');
    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->getItems();
        $this->isModal = true;
    }

    public function closeCreateModal()
    {
        $this->isModal = false;
        
        if ($this->item_id) {
            $this->dispatchBrowserEvent('reset-selected-item');
        }
    }

    public function openEditModal($modifierItemId)
    {
        $modifierItem = ModelsModifierItem::find($modifierItemId);
        $this->modifierItemId = $modifierItemId;

        $this->modifier_id = $modifierItem->modifier_id;
        $this->item_id = $modifierItem->item_id;
        $this->quantity = $modifierItem->quantity;
        $this->price = $modifierItem->price;

        $item = Item::find($modifierItem->item->id);
        $this->selectedItem = $item->name_with_brand;

        $this->isModal = true;
    }
    
    public function confirmDeleteModifierItem($modifierItemId)
    {
        $this->dispatchBrowserEvent('swal:confirmDeleteModifierItem', ['modifierItemId' => $modifierItemId]);
    }

    public function confirmDelete($modifierItemId)
    {
        session()->flash('message', 'Modifier Item was deleted!');

        ModelsModifierItem::find($modifierItemId)->delete();
    }
    
    public function store()
    {
        $validated = $this->validate();

        ModelsModifierItem::updateOrCreate(['id' => $this->modifierItemId], [
            'modifier_id' => $this->modifierId,
            'item_id' => $validated['item_id'],
            'price' => $validated['price'],
            'quantity' => $validated['quantity'],
        ]);

        session()->flash('message', $this->modifierItemId ? 'Modifier Item was updated.' : 'Modifier Item was created.');

        $this->closeCreateModal();
    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function mount($modifierId)
    {
        $this->modifierId = $modifierId;
    }

    public function render()
    {
        $modifier = Modifier::find($this->modifierId);

        $modifierItems = $modifier->modifierItems()
            ->when($this->search, function ($query) {
                $query->whereHas('item', function ($query) {
                    $query->searchItems($this->search);
                });
            })->paginate();

        return view('livewire.modifiers.modifier-item', compact('modifier', 'modifierItems'));
    }
}

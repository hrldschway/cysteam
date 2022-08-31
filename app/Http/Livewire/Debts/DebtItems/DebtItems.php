<?php

namespace App\Http\Livewire\Debts\DebtItems;

use App\Models\Debt;
use App\Models\DebtItem;
use App\Models\Item;
use Livewire\Component;
use Livewire\WithPagination;

class DebtItems extends Component
{

    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;

    public $isModal = false;

    public $debtItemId;

    public $debtId;

    public $items;

    public $item_id, $quantity, $price, $total;

    protected function rules()
    {
        return [
            'item_id' => ['required'],
            'quantity' => ['required', 'numeric'],
            'price' => ['required', 'numeric'],
        ];
    }

    protected $validationAttributes = [
        'item_id' => 'item',
    ];

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function updatedPriceFromItem()
    {
        $item = Item::find($this->item_id);
        $this->price = floatval($item->price);
    }

    public function updatedQuantity()
    {
        $this->total = floatval($this->quantity) * floatval($this->price);
    }

    public function updatedPrice()
    {
        $this->total = floatval($this->quantity) * floatval($this->price);
    }

    private function resetForm()
    {
        $this->reset([
            'debtItemId',
            'item_id',
            'quantity',
            'price',
            'total',
            'items',
        ]);
    }

    public function getItems()
    {
        $this->dispatchBrowserEvent('load-items');
    }

    public function store()
    {
        $validated = $this->validate();

        DebtItem::updateOrCreate(['id' => $this->debtItemId], [
            'debt_id' => $this->debtId,
            'item_id' => $this->item_id,
            'quantity' => $this->quantity,
            'price' => $this->price,
            'total' => $this->total
        ]);

        session()->flash('message', $this->debtItemId ? 'Debt item was updated.' : 'Debt item was created.');
        
        $this->closeCreateModal();

    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->getItems();
        $this->isModal = true;
    }

    public function closeCreateModal()
    {
        if ($this->item_id) {
            $this->dispatchBrowserEvent('reset-selected-item');
        }
 
        $this->resetForm();

        $this->isModal = false;    
    }

    public function openEditModal($debtItemId)
    {
        $debtItem = DebtItem::find($debtItemId);
        $this->debtItemId = $debtItemId;

        $this->debt_id = $debtItem->debt_id;
        $this->item_id = $debtItem->item_id;

        $this->quantity = $debtItem->quantity;
        $this->price = $debtItem->price;
        $this->total = $debtItem->total;

        $this->isModal = true;
    }

    public function confirmDelete($debtItemId)
    {
        session()->flash('message', 'Debt item was deleted!');

        DebtItem::find($debtItemId)->delete();
    }

    public function confirm($debtItemId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['debtItemId' => $debtItemId]);
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function mount($debtId)
    { 
        $this->debtId = $debtId;
    }

    public function render()
    {  
        $debt = Debt::find($this->debtId);

        $debtItems = $debt->debtItems()->searchDebtItems($this->search)->latest()->paginate();

        return view('livewire.debts.debt-items.debt-items', compact('debtItems'));
    }
}

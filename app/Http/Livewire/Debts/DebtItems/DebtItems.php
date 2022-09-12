<?php

namespace App\Http\Livewire\Debts\DebtItems;

use App\Enums\CollectionTransactionType;
use App\Models\Debt;
use App\Models\DebtItem;
use App\Models\Item;
use App\Traits\CollectionTrait;
use Livewire\Component;
use Livewire\WithPagination;

class DebtItems extends Component
{

    use WithPagination;
    use CollectionTrait;

    protected $paginationTheme = 'bootstrap';

    public $search;

    public $isModal = false;

    public $debtItemId;

    public $debtId;

    public $items;

    public $selectedItem;

    public $itemId, $quantity, $price, $total;

    protected function rules()
    {
        return [
            'itemId' => ['required'],
            'quantity' => ['required', 'numeric', 'gt:0'],
            'price' => ['required', 'numeric', 'gt:0'],
        ];
    }

    protected $validationAttributes = [
        'itemId' => 'item',
    ];

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function updatedItemId()
    {
        $item = Item::find($this->itemId);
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
            'itemId',
            'quantity',
            'price',
            'total',
            'items',
            'selectedItem'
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
            'debt_id'  =>  $this->debtId,
            'item_id'  =>  $this->itemId,
            'quantity' =>  $this->quantity,
            'price'    =>  $this->price,
            'total'    =>  $this->total
        ]);

        $debt = Debt::find($this->debtId);
        $debt->amount_due = $debt->debtItems()->sum('total');
        $debt->save();

        $this->dispatchBrowserEvent('reset-item-select');

        session()->flash('message', $this->debtItemId ? 'Debt item was updated.' : 'Debt item was created.');
        
        $this->closeCreateModal();

    }

    public function submitDebt()
    {
        $debt = Debt::find($this->debtId);

        if ($debt->debtItems->count() > 0) {
            $debtAmount = $debt->debtItems()->sum('total');
        } else {
            $debtAmount = $debt->amount_due;
        }
        
        $debt->amount_due = $debtAmount;
        $debt->is_submitted = 1;
        $debt->save();

        $this->collectionTransaction($debt, $debt->customer, CollectionTransactionType::ADD(), $debt->amount_due, $debt->due_date);

        session()->flash('confirmationMessage', 'Debt was submitted.');
    }

    public function submit()
    {
        $this->dispatchBrowserEvent('swal:submit');
    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->getItems();
        $this->isModal = true;
    }

    public function closeCreateModal()
    {
        $this->dispatchBrowserEvent('reset-item-select');
        $this->resetForm();
        $this->isModal = false;    
    }

    public function openEditModal($debtItemId)
    {
        $debtItem = DebtItem::find($debtItemId);
        $this->debtItemId = $debtItemId;

        $this->debt_id = $debtItem->debt_id;
        $this->itemId = $debtItem->item_id;

        $this->quantity = $debtItem->quantity;
        $this->price = $debtItem->price;
        $this->total = $debtItem->total;

        $item = Item::find($debtItem->id);
        $this->selectedItem = $item->name;

        $this->isModal = true;
    }

    public function confirmDelete($debtItemId)
    {
        session()->flash('message', 'Debt item was deleted!');

        $debtItem = DebtItem::find($debtItemId);

        $debt = Debt::find($this->debtId);
        $debt->amount_due = $debt->amount_due - $debtItem->total;
        $debt->save();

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

        return view('livewire.debts.debt-items.debt-items', compact('debtItems', 'debt'));
    }
}

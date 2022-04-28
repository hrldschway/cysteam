<?php

namespace App\Http\Livewire\InventoryCountDiscrepancies;

use App\Enums\TransactionType;
use App\Enums\GeneralInventoryType;
use App\Models\InventoryCountDiscrepancy;
use App\Models\Item;
use App\Models\Inventory;
use App\Models\InventoryExpense;
use App\Traits\GeneralInventorable;
use App\Traits\InventoryCountDiscrepancyTrait;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Carbon\Carbon;

class Form extends Component
{
    use InventoryCountDiscrepancyTrait, GeneralInventorable;

    public $inventoryCountDiscrepancyId;

    public $selectedItem;

    public $selectedTransactionType;

    public $selectedItemInventoryQuantity = 0;

    public $actualInventoryQuantity = 0;

    public $latestInventoryCountDiscrepancyDate;

    public $date;

    protected function rules()
    {
        return [
            'selectedItem' => ['required', 'exists:items,id'],
            'date' => [
                'required', 'date', 'after:' . $this->latestInventoryCountDiscrepancyDate,
                'before_or_equal:' . date('m/d/Y')
            ],
            'actualInventoryQuantity' => ['required', 'numeric']
        ];
    }

    protected function messages()
    {
        $startDate = Carbon::parse($this->latestInventoryCountDiscrepancyDate)
            ->addDay()->format('F j, Y');

        $endDate = Carbon::now()->format('F j, Y');

        if (Carbon::parse($startDate)->diffInDays($endDate) > 1) {
            $dateErrorMessage = 'between ' . $startDate . ' to ' . $endDate . '.';
        } else {
            $dateErrorMessage = 'of ' . $startDate . '.';
        }

        return [
            'selectedItem.required' => 'Please select an item.',
            'selectedItem.exists'   => 'Please select a valid item.',
            'date.after' => 'The date must be a date ' . $dateErrorMessage,
            'date.before_or_equal' => 'The date must be a date ' . $dateErrorMessage,
        ];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function updatedSelectedItem($value)
    {
        $item = Item::find($value);

        $item && $this->selectedItemInventoryQuantity = $item->inventories()->selectRaw('SUM(quantity) as quantity')->sum('quantity');

        $latestInventoryCountDiscrepancy = $item->inventoryCountDiscrepancies()->latest()->first();

        $this->latestInventoryCountDiscrepancyDate = Carbon::yesterday()->format('m/d/Y');

        if ($latestInventoryCountDiscrepancy) {
            $this->latestInventoryCountDiscrepancyDate = Carbon::parse($latestInventoryCountDiscrepancy->date)
                ->format('m/d/Y');
        }
    }

    public function save()
    {
        $this->validate();

        if ($this->actualInventoryQuantity == $this->selectedItemInventoryQuantity) {
            $this->addError('actualInventoryQuantity', 'The Actual Inventory Quantity must not be equal to Item Inventory Quantity');
            return;
        }

        $item = Item::find($this->selectedItem);

        $discrepancyQuantity = ($this->actualInventoryQuantity - $this->selectedItemInventoryQuantity);

        $inventoryCountDiscrepancy = new InventoryCountDiscrepancy();
        $inventoryCountDiscrepancy->item_id = $item->id;
        $inventoryCountDiscrepancy->quantity = $this->selectedItemInventoryQuantity;
        $inventoryCountDiscrepancy->actual_inventory = $this->actualInventoryQuantity;
        $inventoryCountDiscrepancy->discrepancy = $discrepancyQuantity;
        $inventoryCountDiscrepancy->date = Carbon::parse($this->date)->format('Y-m-d');
        $inventoryCountDiscrepancy->save();

        $hasException = $this->adjustInventoryQuantities($item, $inventoryCountDiscrepancy);
        if ($hasException) {
            session()->flash('error', 'Cannot adjust the quantities of inventories using the inventory count discrepancy.');
            return redirect()->back();
        }

        $statusMessage = 'The inventory count discrepancy for item '
            . $item->name . ($item->brand ? ' (' . object_get($item->brand, 'name', null) . ')' : null)
            . ' for today was created.';

        session()->flash('status', $statusMessage);

        return redirect()->route('inventoryCountDiscrepancies.index');
    }

    public function mount()
    {
        $this->latestInventoryCountDiscrepancyDate = Carbon::yesterday()->format('m/d/Y');
        $this->date = Carbon::now()->format('m/d/Y');
        $this->selectedTransactionType = TransactionType::FOR_CHARGING;
    }

    public function render()
    {
        $transactionTypes = TransactionType::getValues();
        return view('livewire.inventory-count-discrepancies.form', compact('transactionTypes'));
    }
}

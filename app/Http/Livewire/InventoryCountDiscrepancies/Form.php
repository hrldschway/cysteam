<?php

namespace App\Http\Livewire\InventoryCountDiscrepancies;

use App\Enums\TransactionType;
use App\Enums\GeneralInventoryType;
use App\Models\InventoryCountDiscrepancy;
use App\Models\Item;
use App\Models\Inventory;
use App\Models\InventoryExpense;
use App\Traits\GeneralInventorable;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Carbon\Carbon;

class Form extends Component
{
    use GeneralInventorable;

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
            'date' => ['required', 'date', 'after:' . $this->latestInventoryCountDiscrepancyDate,
                'before_or_equal:' . date('m/d/Y')],
            'actualInventoryQuantity' => ['required', 'numeric']
        ];
    }

    protected function messages()
    {
        $startDate = Carbon::parse($this->latestInventoryCountDiscrepancyDate)
            ->addDay()->format('F j, Y');

        $endDate = Carbon::now()->format('F j, Y');

        if(Carbon::parse($startDate)->diffInDays($endDate) > 1) {
            $dateErrorMessage = 'between ' . $startDate . ' to ' . $endDate . '.';
        } else {
            $dateErrorMessage = 'of '. $startDate . '.';
        }

        return [
            'selectedItem.required' => 'Please select an item.',
            'selectedItem.exists'   => 'Please select a valid item.',
            'date.after' => 'The date must be a date ' . $dateErrorMessage,
            'date.before_or_equal' => 'The date must be a date ' . $dateErrorMessage,
        ];
    }

    protected function checkQuantities(Item $item, InventoryCountDiscrepancy $inventoryCountDiscrepancy)
    {
        DB::transaction(function () use($item, $inventoryCountDiscrepancy) {
            if($this->selectedItemInventoryQuantity > $this->actualInventoryQuantity) {
                $totalDiscrepancyQuantity = ($this->selectedItemInventoryQuantity - $this->actualInventoryQuantity);
                
                $inventories = $item->inventories()->where('quantity', '>', 0)
                    ->orderBy('created_at')->get();
                
                $discrepancyQuantity = $totalDiscrepancyQuantity;
                foreach ($inventories as $inventory) {
                    if ($inventory->quantity >= $discrepancyQuantity) {
                        $removeQuantity = $inventory->quantity - $discrepancyQuantity;
                        $currentDiscrepancyQuantity = $discrepancyQuantity;
                        $discrepancyQuantity = 0;
                    } else {
                        $removeQuantity = 0;
                        $discrepancyQuantity -= $inventory->quantity;
                        $currentDiscrepancyQuantity = $inventory->quantity;
                    }
    
                    $inventory->quantity = $removeQuantity;
                    $inventory->save();

                    // Add to inventory expense for recording.
                    $inventoryExpense = new InventoryExpense();
                    $inventoryExpense->inventory_id = $inventory->id;
                    $inventoryExpense->inventory_count_discrepancy_id = $inventoryCountDiscrepancy->id;
                    $inventoryExpense->total_amount = $currentDiscrepancyQuantity * $inventory->purchase_price;
                    $inventoryExpense->save();
    
                    if ($discrepancyQuantity === 0) {
                        continue;
                    }
                }
    
                $this->generateGeneralInventory($inventoryCountDiscrepancy, 
                    GeneralInventoryType::CREDIT, $totalDiscrepancyQuantity);
            } elseif($this->actualInventoryQuantity > $this->selectedItemInventoryQuantity) {
                $discrepancyQuantity = ($this->actualInventoryQuantity - $this->selectedItemInventoryQuantity);
    
                $inventory = new Inventory();
                $inventory->item_id = $item->id;
                $inventory->user_id = auth()->user()->id;
                $inventory->purchase_price = 0;
                
                if ($item->inventories->isNotEmpty()) {
                    $existingInventory = $item->inventories()->where('purchase_price', '!=', 0)
                        ->where('quantity', '>', 0)
                        ->orderByDesc('id')->latest()->get()->first();

                    if ($existingInventory) {
                        $inventory->purchase_price = $existingInventory->purchase_price;
                    }
                }

                $inventory->quantity = $discrepancyQuantity;
                $inventory->source_type = get_class($inventoryCountDiscrepancy);
                $inventory->source_id = $inventoryCountDiscrepancy->id;
                $inventory->save();
    
                $this->generateGeneralInventory($inventoryCountDiscrepancy, 
                    GeneralInventoryType::DEBIT, $discrepancyQuantity);
            }
        });
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function updatedSelectedItem($value)
    {
        $item = Item::find($value);

        $item && $this->selectedItemInventoryQuantity = $item->inventories->sum('quantity');

        $latestInventoryCountDiscrepancy = $item->inventoryCountDiscrepancies()->latest()->first();

        $this->latestInventoryCountDiscrepancyDate = Carbon::yesterday()->format('m/d/Y');

        if($latestInventoryCountDiscrepancy) {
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

        $inventoryCountDiscrepancy = InventoryCountDiscrepancy::find($this->inventoryCountDiscrepancyId);

        $discrepancyQuantity = ($this->actualInventoryQuantity - $this->selectedItemInventoryQuantity);

        $inventoryCountDiscrepancy = new InventoryCountDiscrepancy();
        $inventoryCountDiscrepancy->item_id = $item->id;
        $inventoryCountDiscrepancy->quantity = $this->selectedItemInventoryQuantity;
        $inventoryCountDiscrepancy->actual_inventory = $this->actualInventoryQuantity;
        $inventoryCountDiscrepancy->discrepancy = $discrepancyQuantity;
        $inventoryCountDiscrepancy->date = Carbon::parse($this->date)->format('Y-m-d');
        $inventoryCountDiscrepancy->save();

        $this->checkQuantities($item, $inventoryCountDiscrepancy);

        $statusMessage = 'The inventory count discrepancy for item ' 
            . $item->name . ($item->brand ? ' (' . object_get($item->brand, 'name', null) . ')' : null)
            . ' for today was created.';
        
        session()->flash('status', $statusMessage);

        return redirect()->route('inventoryCountDiscrepancies.index');
    }

    public function mount($inventoryCountDiscrepancy = null)
    {
        $this->inventoryCountDiscrepancyId = $inventoryCountDiscrepancy;
        $this->latestInventoryCountDiscrepancyDate = Carbon::yesterday()->format('m/d/Y');
        $this->date = Carbon::now()->format('m/d/Y');
        $this->selectedTransactionType = TransactionType::FOR_CHARGING;
    }

    public function render()
    {
        $inventoryCountDiscrepancy = InventoryCountDiscrepancy::find($this->inventoryCountDiscrepancyId);

        $transactionTypes = TransactionType::getValues();

        return view('livewire.inventory-count-discrepancies.form', 
            compact('inventoryCountDiscrepancy', 'transactionTypes'));
    }
}

<?php

namespace App\Http\Livewire\InventoryCountDiscrepancies;

use App\Enums\GeneralInventoryType;
use App\Models\InventoryCountDiscrepancy;
use App\Models\Item;
use App\Models\Inventory;
use App\Models\InventoryExpense;
use App\Traits\GeneralInventorable;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Form extends Component
{
    use GeneralInventorable;

    public $inventoryCountDiscrepancyId;

    public $selectedItem;

    public $selectedItemInventoryQuantity = 0;

    public $actualInventoryQuantity = 0;

    protected function rules()
    {
        return [
            'selectedItem' => ['required', 'exists:items,id'],
            'actualInventoryQuantity' => ['numeric']
        ];
    }

    protected function messages()
    {
        return [
            'selectedItem.required' => 'Please select an item.',
            'selectedItem.exists'   => 'Please select a valid item.',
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
                $inventory->quantity = $discrepancyQuantity;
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
    }

    public function save()
    {
        $this->validate();

        $item = Item::find($this->selectedItem);

        $inventoryCountDiscrepancy = InventoryCountDiscrepancy::find($this->inventoryCountDiscrepancyId);

        $discrepancyQuantity = ($this->actualInventoryQuantity - $this->selectedItemInventoryQuantity);

        $inventoryCountDiscrepancy = new InventoryCountDiscrepancy();
        $inventoryCountDiscrepancy->item_id = $item->id;
        $inventoryCountDiscrepancy->quantity = $this->selectedItemInventoryQuantity;
        $inventoryCountDiscrepancy->actual_inventory = $this->actualInventoryQuantity;
        $inventoryCountDiscrepancy->discrepancy = $discrepancyQuantity;
        $inventoryCountDiscrepancy->date = date('Y-m-d');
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
    }

    public function render()
    {
        $inventoryCountDiscrepancy = InventoryCountDiscrepancy::find($this->inventoryCountDiscrepancyId);

        return view('livewire.inventory-count-discrepancies.form', compact('inventoryCountDiscrepancy'));
    }
}

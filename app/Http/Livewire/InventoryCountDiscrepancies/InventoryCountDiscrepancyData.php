<?php

namespace App\Http\Livewire\InventoryCountDiscrepancies;

use App\Models\InventoryCountDiscrepancy;
use Livewire\Component;

class InventoryCountDiscrepancyData extends Component
{
    public $columnName;

    public $value;

    public InventoryCountDiscrepancy $inventoryCountDiscrepancy;

    protected function rules()
    {
        return [
            'value' => ['required', 'numeric'],
        ];
    }

    public function updatedValue($value)
    {
        $this->validate();

        $this->inventoryCountDiscrepancy->{$this->columnName} = $value;

        if($this->columnName == 'actual_inventory') {
            $this->inventoryCountDiscrepancy->discrepancy = ($value - $this->inventoryCountDiscrepancy->quantity);
        }

        $this->inventoryCountDiscrepancy->save();

        return redirect()->route('inventoryCountDiscrepancies.index');
    }

    public function mount($inventoryCountDiscrepancyId, $columnName, $value)
    {
        $this->inventoryCountDiscrepancy = InventoryCountDiscrepancy::find($inventoryCountDiscrepancyId);
        $this->columnName = $columnName;
        $this->value = $value;
    }

    public function render()
    {
        return view('livewire.inventory-count-discrepancies.inventory-count-discrepancy-data');
    }
}

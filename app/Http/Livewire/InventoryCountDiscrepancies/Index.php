<?php

namespace App\Http\Livewire\InventoryCountDiscrepancies;

use App\Enums\GeneralInventoryType;
use App\Models\InventoryCountDiscrepancy;
use App\Traits\GeneralInventorable;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination, GeneralInventorable;

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'search' => ['except' => ''],
        'page' => ['except' => 1],
    ];

    protected function getListeners() {
        return ['saveToGeneralInventory'];
    }

    public $search;

    public $startDateRange;

    public $endDateRange;

    public $itemId;

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function saveToGeneralInventory($inventoryCountDiscrepancyId)
    {
        request()->session()->flash('status', 'The inventory count discrepancy was added to general inventory.');

        $inventoryCountDiscrepancy = InventoryCountDiscrepancy::find($inventoryCountDiscrepancyId);
        $inventoryCountDiscrepancy->date = Carbon::today();
        $inventoryCountDiscrepancy->save();
        
        $quantity = abs($inventoryCountDiscrepancy->discrepancy);

        if ($inventoryCountDiscrepancy->actual_inventory > $inventoryCountDiscrepancy->quantity) {
            $this->generateGeneralInventory($inventoryCountDiscrepancy, GeneralInventoryType::DEBIT(), $quantity);
        } elseif ($inventoryCountDiscrepancy->actual_inventory < $inventoryCountDiscrepancy->quantity) {
            $this->generateGeneralInventory($inventoryCountDiscrepancy, GeneralInventoryType::CREDIT(), $quantity);
        }

        return redirect()->route('inventoryCountDiscrepancies.index');
    }

    public function confirm($inventoryCountDiscrepancyId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['inventoryCountDiscrepancyId' => $inventoryCountDiscrepancyId]);
    }

    public function mount()
    {
        $this->startDateRange = '0000-00-00';
        $this->endDateRange = date('Y-m-d');
    }

    public function render()
    {
        $inventoryCountDiscrepancies = InventoryCountDiscrepancy::searchInventoryCountDiscrepancies($this->search)
                                            ->whereDate('date', '>=' , $this->startDateRange)
                                            ->whereDate('date', '<=' , $this->endDateRange)
                                            ->when(request()->id, function($query) {
                                                $query->where('id', request()->id);
                                            })->paginate();

        return view('livewire.inventory-count-discrepancies.index', compact('inventoryCountDiscrepancies'));
    }
}

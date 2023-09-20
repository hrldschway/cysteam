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
        'startDateRange' => ['except' => '', 'as' => 'start'],
        'endDateRange' => ['except' => '', 'as' => 'end'],
        'search' => ['except' => ''],
        'page' => ['except' => 1],
    ];

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'saveToGeneralInventory'
        ];
    }

    public $search;

    public $startDateRange;

    public $endDateRange;

    public $itemId;

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function confirm($inventoryCountDiscrepancyId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['inventoryCountDiscrepancyId' => $inventoryCountDiscrepancyId]);
    }

    public function mount()
    {
        $this->startDateRange = request()->start ?? Carbon::today()->format('Y-m-d');
        $this->endDateRange = request()->end ?? Carbon::today()->format('Y-m-d');
    }

    public function render()
    {
        $totalNegativeInventoryDiscrepancy = InventoryCountDiscrepancy::where('discrepancy', '<', 0)
            ->whereDate('created_at', '>=', $this->startDateRange)
            ->whereDate('created_at', '<=', $this->endDateRange)
            ->count();
        $totalPositiveInventoryDiscrepancy = InventoryCountDiscrepancy::where('discrepancy', '>', 0)
            ->whereDate('created_at', '>=', $this->startDateRange)
            ->whereDate('created_at', '<=', $this->endDateRange)
            ->count();
        $totalEqualInventoryDiscrepancy = InventoryCountDiscrepancy::where('discrepancy', '=', 0)
            ->whereDate('created_at', '>=', $this->startDateRange)
            ->whereDate('created_at', '<=', $this->endDateRange)
            ->count();

        $inventoryCountDiscrepancies = InventoryCountDiscrepancy::searchInventoryCountDiscrepancies($this->search)
            ->whereDate('date', '>=', $this->startDateRange)
            ->whereDate('date', '<=', $this->endDateRange)
            ->when(request()->id, function ($query) {
                $query->where('id', request()->id);
            })->orderByDesc('date', 'id')
            ->paginate();

        return view('livewire.inventory-count-discrepancies.index', compact(
            'inventoryCountDiscrepancies',
            'totalNegativeInventoryDiscrepancy',
            'totalPositiveInventoryDiscrepancy',
            'totalEqualInventoryDiscrepancy'
        ));
    }
}

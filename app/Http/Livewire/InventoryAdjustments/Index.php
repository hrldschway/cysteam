<?php

namespace App\Http\Livewire\InventoryAdjustments;

use App\Enums\AdjustmentType;
use App\Models\InventoryAdjustment;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination, LivewireAlert;

    protected $paginationTheme  = 'bootstrap';
    protected $queryString = [
        'page' => ['except' => 1],
        'search' => ['except' => ''],
        'adjustmentType' => ['except' => 'All'],
    ];

    public $search;
    public $startDate;
    public $endDate;
    public $adjustmentType = 'All';

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh'
        ];
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function mount($startDate = null, $endDate = null)
    {
        $this->startDate = $startDate != null ? $startDate : date('Y-m-d');
        $this->endDate = $endDate != null ? $endDate : date('Y-m-d');
    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function fetchData()
    {
        return InventoryAdjustment::searchinventoryAdjustments($this->search)
            ->where(function ($query) {
                $query->whereDate('created_at', '>=', $this->startDate)
                    ->whereDate('created_at', '<=', $this->endDate);
            })->when($this->adjustmentType != 'All', function ($query) {
                $query->where('adjustment_type', $this->adjustmentType);
            })->orderByDesc('created_at')->orderBy('adjustment_type')->paginate();
    }

    public function render()
    {
        $badStock = InventoryAdjustment::where('adjustment_type', AdjustmentType::BADSTOCK())
            ->whereDate('created_at', '>=', $this->startDate)
            ->whereDate('created_at', '<=', $this->endDate)->get();

        $breakages = InventoryAdjustment::where('adjustment_type', AdjustmentType::BREAKAGES())
            ->whereDate('created_at', '>=', $this->startDate)
            ->whereDate('created_at', '<=', $this->endDate)->get();

        $losses = InventoryAdjustment::where('adjustment_type', AdjustmentType::LOSSES())
            ->whereDate('created_at', '>=', $this->startDate)
            ->whereDate('created_at', '<=', $this->endDate)->get();

        $obsolete = InventoryAdjustment::where('adjustment_type', AdjustmentType::OBSOLETE())
            ->whereDate('created_at', '>=', $this->startDate)
            ->whereDate('created_at', '<=', $this->endDate)->get();

        $totalBadStock = $badStock->sum('quantity');
        $totalBreakages = $breakages->sum('quantity');
        $totalLosses = $losses->sum('quantity');
        $totalObsolete = $obsolete->sum('quantity');

        $adjustmentTypes = AdjustmentType::getValues();
        $inventoryAdjustments = $this->fetchData();

        return view('livewire.inventory-adjustments.index', 
            compact(
                'inventoryAdjustments', 
                'adjustmentTypes', 
                'totalBadStock', 
                'totalLosses', 
                'totalObsolete', 
                'totalBreakages'
            )
        );
    }
}

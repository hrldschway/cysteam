<?php

namespace App\Http\Livewire\InventoryAdjustments;

use App\Enums\AdjustmentType;
use App\Models\InventoryAdjustment;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme  = 'bootstrap';

    protected $queryString = [
        'search' => ['except' => ''],
    ];

    public $adjustmentType = 'All';
    
    public $search;

    public $startDateRange;

    public $endDateRange;


    public function updateSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $adjustmentTypes = AdjustmentType::getValues();

        $inventoryAdjustments = InventoryAdjustment::searchinventoryAdjustments($this->search)
                ->when($this->startDateRange && $this->endDateRange, function($query) {
                    $query->whereDate('created_at', '>=', $this->startDateRange)
                        ->whereDate('created_at', '<=', $this->endDateRange);
                })->when($this->adjustmentType != 'All', function($query) {
                    $query->where('adjustment_type', $this->adjustmentType);
                })->orderByDesc('created_at')->orderBy('adjustment_type')->paginate(15);

                $badStock = InventoryAdjustment::where('adjustment_type', AdjustmentType::BADSTOCK())->
                when($this->startDateRange && $this->endDateRange, function($query) {
                    $query->whereDate('created_at', '>=', $this->startDateRange)
                        ->whereDate('created_at', '<=', $this->endDateRange);
                })->get();
        
                $totalBadStock = $badStock->sum('quantity');
        
                $breakages = InventoryAdjustment::where('adjustment_type', AdjustmentType::BREAKAGES())->
                    when($this->startDateRange && $this->endDateRange, function($query) {
                        $query->whereDate('created_at', '>=', $this->startDateRange)
                            ->whereDate('created_at', '<=', $this->endDateRange);
                    })->get();
        
                $totalBreakages = $breakages->sum('quantity');
        
                $losses = InventoryAdjustment::where('adjustment_type', AdjustmentType::LOSSES())->
                    when($this->startDateRange && $this->endDateRange, function($query) {
                        $query->whereDate('created_at', '>=', $this->startDateRange)
                            ->whereDate('created_at', '<=', $this->endDateRange);
                    })->get();
        
                $totalLosses = $losses->sum('quantity');
        
                $obsolete = InventoryAdjustment::where('adjustment_type', AdjustmentType::OBSOLETE())->
                    when($this->startDateRange && $this->endDateRange, function($query) {
                        $query->whereDate('created_at', '>=', $this->startDateRange)
                            ->whereDate('created_at', '<=', $this->endDateRange);
                    })->get();
        
                $totalObsolete = $obsolete->sum('quantity');
        

        return view('livewire.inventory-adjustments.index', compact('inventoryAdjustments', 'adjustmentTypes', 'totalBadStock', 'totalBreakages', 'totalLosses', 'totalObsolete'));
    }
}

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

    public function updateSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $adjustmentTypes = AdjustmentType::getValues();

        $inventoryAdjustments = InventoryAdjustment::searchinventoryAdjustments($this->search)
                ->when($this->adjustmentType != 'All', function($query) {
                    $query->where('adjustment_type', $this->adjustmentType);
                })->orderByDesc('created_at')->orderBy('adjustment_type')->paginate(15);

        return view('livewire.inventory-adjustments.index', compact('inventoryAdjustments', 'adjustmentTypes'));
    }
}

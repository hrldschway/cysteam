<?php

namespace App\Http\Livewire\InventoryAdjustments;

use App\Enums\AdjustmentType;
use App\Enums\GeneralInventoryType;
use App\Enums\TransactionType;
use App\Models\InventoryAdjustment;
use App\Traits\GeneralInventorable;
use BenSampo\Enum\Rules\EnumValue;
use Livewire\Component;
use Livewire\WithPagination;
use phpDocumentor\Reflection\PseudoTypes\True_;

class Index extends Component
{
    use GeneralInventorable;

    use WithPagination;

    protected $paginationTheme  = 'bootstrap';

    protected $queryString = [
        'page' => ['except' => 1],
        'search' => ['except' => ''],
        'adjustmentType' => ['except' => 'All'],
    ];

    public $adjustmentType = 'All';
    
    public $search;

    public $startDate;

    public $endDate;

    public $isModal = false;

    public $inventoryAdjustmentId;

    public $user_id, $item_id, $date, $adjustment_type, $transaction_type, $quantity, $reason;

    public $is_subtracted = true;

    public $adjustmentTypes1, $transactionTypes;

    public $items;

    public $isButtonEnabled = true;

    protected function rules()
    {
        return [
            'item_id' => ['required'],
            'date' => ['date', 'required'],
            'adjustment_type' => ['bail', 'required', new EnumValue(AdjustmentType::class)],
            'quantity' => ['numeric', 'required', 'gt:0'],
            'transaction_type' => ['bail', 'required', new EnumValue(TransactionType::class)],
            'reason' => ['bail', 'required'],
            'is_subtracted' => ['bail', 'boolean', 'required'],
        ];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    private function resetForm()
    {
        $this->reset([
            'item_id',
            'date',
            'adjustment_type',
            'transaction_type',
            'quantity',
            'reason',
            'is_subtracted',
            'items',
            'inventoryAdjustmentId',
            'adjustmentTypes1',
            'transactionTypes',
            'isButtonEnabled',
        ]);
    }

    public function getItems()
    {
        $this->dispatchBrowserEvent('load-items');
    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->getItems();
        $this->isModal = true;
    }

    public function closeCreateModal()
    {
        $this->isModal = false;

        if ($this->item_id) {
            $this->dispatchBrowserEvent('reset-selected-item');
        }

        if ($this->adjustment_type) {
            $this->dispatchBrowserEvent('reset-selected-adjustment_type');
        }

        if ($this->transaction_type) {
            $this->dispatchBrowserEvent('reset-selected-transaction_type');
        }
    }

    public function store()
    {
        $this->validate();

        if (!$this->isButtonEnabled) {
            return;
        }

        $inventoryAdjustment = InventoryAdjustment::updateOrCreate(['id' => $this->inventoryAdjustmentId], [
            'item_id' => $this->item_id,
            'date' => $this->date,
            'adjustment_type' => $this->adjustment_type,
            'transaction_type'   => $this->transaction_type,
            'quantity' => $this->quantity,
            'reason'  => $this->reason,
            'is_subtracted'     => $this->is_subtracted,
            'user_id'     => auth()->user()->id
        ]);

        if ($inventoryAdjustment->is_subtracted == true) {
            $inventories = $inventoryAdjustment->item->inventories()->oldest()->get();

            $quantity = $inventoryAdjustment->quantity;

            foreach ($inventories as $inventory) {
                if($quantity > $inventory->quantity) {
                    $quantity -= $inventory->quantity;
                    $inventory->quantity = 0;
                } else {
                    $inventory->quantity -= $quantity;
                    $quantity = 0;
                }

                $inventory->save();

                if($quantity === 0) {
                    continue;
                }
            }

            $this->generateGeneralInventory($inventoryAdjustment, GeneralInventoryType::CREDIT());
        }

        session()->flash('message', $this->inventoryAdjustmentId ? 'Inventory Adjustment was updated.' : 'Inventory Adjustment was created.');
        
        $this->isButtonEnabled = false;
        
        $this->closeCreateModal();
    }

    public function updateSearch()
    {
        $this->resetPage();
    }

    public function updatedAdjustmentType()
    {
        $this->resetPage();
    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function mount($startDate = null, $endDate = null)
    {
        $this->startDate = $startDate != null ? $startDate : date('Y-m-d');
        $this->endDate = $endDate != null ? $endDate : date('Y-m-d');
    }

    public function render()
    {
        $badStock = InventoryAdjustment::where('adjustment_type', AdjustmentType::BADSTOCK())
            ->whereDate('created_at', '>=', $this->startDate)
            ->whereDate('created_at', '<=', $this->endDate)->get();
        
        $totalBadStock = $badStock->sum('quantity');

        $breakages = InventoryAdjustment::where('adjustment_type', AdjustmentType::BREAKAGES())
            ->whereDate('created_at', '>=', $this->startDate)
            ->whereDate('created_at', '<=', $this->endDate)->get();

        $totalBreakages = $breakages->sum('quantity');

        $losses = InventoryAdjustment::where('adjustment_type', AdjustmentType::LOSSES())
            ->whereDate('created_at', '>=', $this->startDate)
            ->whereDate('created_at', '<=', $this->endDate)->get();

        $totalLosses = $losses->sum('quantity');

        $obsolete = InventoryAdjustment::where('adjustment_type', AdjustmentType::OBSOLETE())
            ->whereDate('created_at', '>=', $this->startDate)
            ->whereDate('created_at', '<=', $this->endDate)->get();

        $totalObsolete = $obsolete->sum('quantity');

        $adjustmentTypes = AdjustmentType::getValues();

        $inventoryAdjustments = InventoryAdjustment::searchinventoryAdjustments($this->search)
                ->where(function ($query) {
                    $query->whereDate('created_at', '>=', $this->startDate)
                    ->whereDate('created_at', '<=', $this->endDate);
                })->when($this->adjustmentType != 'All', function($query) {
                    $query->where('adjustment_type', $this->adjustmentType);
                })->orderByDesc('created_at')->orderBy('adjustment_type')->paginate(15);

        $this->adjustmentTypes1 = AdjustmentType::getValues();

        $this->transactionTypes = TransactionType::getValues();

        return view('livewire.inventory-adjustments.index', compact('inventoryAdjustments', 'adjustmentTypes', 'totalBadStock', 'totalLosses', 'totalObsolete', 'totalBreakages'));
    }
}

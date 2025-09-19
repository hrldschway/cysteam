<?php

namespace App\Http\Livewire\PurchaseOrderItems;

use App\Exports\PurchaseOrderItemsExport;
use App\Models\PurchaseOrderItem;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $sortBy = 'created_at';
    public $sortDirection = 'desc';
    public $search = '';
    public $startDateRange;
    public $endDateRange;
    public $selectedDeliveryStatus = 'All';

    protected $queryString = [
        'search' => ['except' => ''],
        'sortBy' => ['except' => 'created_at'],
        'sortDirection' => ['except' => 'desc'],
        'startDateRange' => ['except' => '', 'as' => 'start'],
        'endDateRange' => ['except' => '', 'as' => 'end'],
        'selectedDeliveryStatus' => ['except' => 'All']
    ];

    public function sortByColumn($column)
    {
        if ($this->sortBy === $column) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $column;
            $this->sortDirection = 'asc';
        }

        $this->resetPage();
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedStartDateRange()
    {
        $this->resetPage();
    }

    public function updatedEndDateRange()
    {
        $this->resetPage();
    }

    public function updatedSelectedDeliveryStatus()
    {
        $this->resetPage();
    }

    public function clearDateRange()
    {
        $this->startDateRange = '';
        $this->endDateRange = '';
        $this->resetPage();
    }

    public function clearAllFilters()
    {
        $this->search = '';
        $this->startDateRange = '';
        $this->endDateRange = '';
        $this->selectedDeliveryStatus = 'All';
        $this->resetPage();
        
        // Emit event to reset daterange picker display
        $this->emit('filtersCleared');
    }

    public function getDeliveryStatus($purchaseOrderItem)
    {
        $orderedQty = $purchaseOrderItem->quantity;
        $receivedQty = $purchaseOrderItem->receiptEntryInventories->sum('quantity');

        if ($receivedQty == 0) {
            return 'pending'; // No delivery yet
        } elseif ($receivedQty >= $orderedQty) {
            return 'completed'; // Fully delivered
        } else {
            return 'partial'; // Partially delivered
        }
    }

    public function getDeliveryStatistics()
    {
        // Check if any filter is applied
        $hasFilters = $this->search || ($this->startDateRange && $this->endDateRange) || $this->selectedDeliveryStatus !== 'All';

        // Get filtered statistics
        $baseQuery = PurchaseOrderItem::query();

        if ($this->search) {
            $baseQuery->where(function ($q) {
                $q->whereHas('purchaseOrder', function ($subQ) {
                    $subQ->where('purchase_order_no', 'like', '%' . $this->search . '%');
                })->orWhereHas('item', function ($subQ) {
                    $subQ->where('name', 'like', '%' . $this->search . '%');
                })->orWhereHas('purchaseOrder.supplier', function ($subQ) {
                    $subQ->where('name', 'like', '%' . $this->search . '%');
                });
            });
        }

        if ($this->startDateRange && $this->endDateRange) {
            $baseQuery->whereDate('purchase_order_items.created_at', '>=', $this->startDateRange)
                      ->whereDate('purchase_order_items.created_at', '<=', $this->endDateRange);
        }

        if ($this->selectedDeliveryStatus !== 'All') {
            // If filtering by specific status, only calculate stats for that status
            $filteredStats = [
                'completed' => 0,
                'partial' => 0,
                'pending' => 0,
                'total' => 0
            ];

            if ($this->selectedDeliveryStatus === 'pending') {
                $count = (clone $baseQuery)->leftJoin('receipt_entry_inventories', 'purchase_order_items.id', '=', 'receipt_entry_inventories.purchase_order_item_id')
                                          ->whereNull('receipt_entry_inventories.id')
                                          ->count('purchase_order_items.id');
                $filteredStats['pending'] = $count;
                $filteredStats['total'] = $count;
            } elseif ($this->selectedDeliveryStatus === 'completed') {
                $count = (clone $baseQuery)->whereRaw('
                    (SELECT COALESCE(SUM(receipt_entry_inventories.quantity), 0) 
                     FROM receipt_entry_inventories 
                     WHERE receipt_entry_inventories.purchase_order_item_id = purchase_order_items.id) >= purchase_order_items.quantity
                ')->count();
                $filteredStats['completed'] = $count;
                $filteredStats['total'] = $count;
            } elseif ($this->selectedDeliveryStatus === 'partial') {
                $count = (clone $baseQuery)->whereRaw('
                    (SELECT COALESCE(SUM(receipt_entry_inventories.quantity), 0) 
                     FROM receipt_entry_inventories 
                     WHERE receipt_entry_inventories.purchase_order_item_id = purchase_order_items.id) > 0
                    AND 
                    (SELECT COALESCE(SUM(receipt_entry_inventories.quantity), 0) 
                     FROM receipt_entry_inventories 
                     WHERE receipt_entry_inventories.purchase_order_item_id = purchase_order_items.id) < purchase_order_items.quantity
                ')->count();
                $filteredStats['partial'] = $count;
                $filteredStats['total'] = $count;
            }
        } else {
            // Calculate all stats when showing all statuses
            $pending = (clone $baseQuery)->leftJoin('receipt_entry_inventories', 'purchase_order_items.id', '=', 'receipt_entry_inventories.purchase_order_item_id')
                                        ->whereNull('receipt_entry_inventories.id')
                                        ->count('purchase_order_items.id');

            $completed = (clone $baseQuery)->whereRaw('
                (SELECT COALESCE(SUM(receipt_entry_inventories.quantity), 0) 
                 FROM receipt_entry_inventories 
                 WHERE receipt_entry_inventories.purchase_order_item_id = purchase_order_items.id) >= purchase_order_items.quantity
            ')->count();

            $partial = (clone $baseQuery)->whereRaw('
                (SELECT COALESCE(SUM(receipt_entry_inventories.quantity), 0) 
                 FROM receipt_entry_inventories 
                 WHERE receipt_entry_inventories.purchase_order_item_id = purchase_order_items.id) > 0
                AND 
                (SELECT COALESCE(SUM(receipt_entry_inventories.quantity), 0) 
                 FROM receipt_entry_inventories 
                 WHERE receipt_entry_inventories.purchase_order_item_id = purchase_order_items.id) < purchase_order_items.quantity
            ')->count();

            $filteredStats = [
                'completed' => $completed,
                'partial' => $partial,
                'pending' => $pending,
                'total' => $pending + $completed + $partial
            ];
        }

        // Get total statistics (without any filters) if filters are applied
        $totalStats = null;
        if ($hasFilters) {
            $totalQuery = PurchaseOrderItem::query();
            
            $totalPending = (clone $totalQuery)->leftJoin('receipt_entry_inventories', 'purchase_order_items.id', '=', 'receipt_entry_inventories.purchase_order_item_id')
                                              ->whereNull('receipt_entry_inventories.id')
                                              ->count('purchase_order_items.id');

            $totalCompleted = (clone $totalQuery)->whereRaw('
                (SELECT COALESCE(SUM(receipt_entry_inventories.quantity), 0) 
                 FROM receipt_entry_inventories 
                 WHERE receipt_entry_inventories.purchase_order_item_id = purchase_order_items.id) >= purchase_order_items.quantity
            ')->count();

            $totalPartial = (clone $totalQuery)->whereRaw('
                (SELECT COALESCE(SUM(receipt_entry_inventories.quantity), 0) 
                 FROM receipt_entry_inventories 
                 WHERE receipt_entry_inventories.purchase_order_item_id = purchase_order_items.id) > 0
                AND 
                (SELECT COALESCE(SUM(receipt_entry_inventories.quantity), 0) 
                 FROM receipt_entry_inventories 
                 WHERE receipt_entry_inventories.purchase_order_item_id = purchase_order_items.id) < purchase_order_items.quantity
            ')->count();

            $totalStats = [
                'completed' => $totalCompleted,
                'partial' => $totalPartial,
                'pending' => $totalPending,
                'total' => $totalPending + $totalCompleted + $totalPartial
            ];
        }

        return [
            'filtered' => $filteredStats,
            'total' => $totalStats,
            'hasFilters' => $hasFilters
        ];
    }

    public function exportExcel()
    {
        return (new PurchaseOrderItemsExport(
            $this->search,
            $this->sortBy,
            $this->sortDirection,
            $this->startDateRange,
            $this->endDateRange,
            $this->selectedDeliveryStatus
        ))->download('purchase-order-items-' . now()->format('Y-m-d') . '.xlsx');
    }

    public function render()
    {
        $query = PurchaseOrderItem::with('purchaseOrder.supplier', 'purchaseOrder.purchaseRequest.user', 'item', 'receiptEntryInventories');

        if ($this->search) {
            $query->where(function ($q) {
                $q->whereHas('purchaseOrder', function ($subQ) {
                    $subQ->where('purchase_order_no', 'like', '%' . $this->search . '%');
                })->orWhereHas('item', function ($subQ) {
                    $subQ->where('name', 'like', '%' . $this->search . '%');
                })->orWhereHas('purchaseOrder.supplier', function ($subQ) {
                    $subQ->where('name', 'like', '%' . $this->search . '%');
                });
            });
        }

        if ($this->startDateRange && $this->endDateRange) {
            $query->whereDate('purchase_order_items.created_at', '>=', $this->startDateRange)
                  ->whereDate('purchase_order_items.created_at', '<=', $this->endDateRange);
        }

        // Apply delivery status filtering using database queries
        if ($this->selectedDeliveryStatus !== 'All') {
            if ($this->selectedDeliveryStatus === 'pending') {
                // No receipts yet - use LEFT JOIN with NULL check
                $query->leftJoin('receipt_entry_inventories', 'purchase_order_items.id', '=', 'receipt_entry_inventories.purchase_order_item_id')
                      ->whereNull('receipt_entry_inventories.id')
                      ->select('purchase_order_items.*');
            } elseif ($this->selectedDeliveryStatus === 'completed') {
                // Fully delivered - received >= ordered
                $query->whereRaw('
                    (SELECT COALESCE(SUM(receipt_entry_inventories.quantity), 0) 
                     FROM receipt_entry_inventories 
                     WHERE receipt_entry_inventories.purchase_order_item_id = purchase_order_items.id) >= purchase_order_items.quantity
                ');
            } elseif ($this->selectedDeliveryStatus === 'partial') {
                // Partially delivered - received > 0 but < ordered
                $query->whereRaw('
                    (SELECT COALESCE(SUM(receipt_entry_inventories.quantity), 0) 
                     FROM receipt_entry_inventories 
                     WHERE receipt_entry_inventories.purchase_order_item_id = purchase_order_items.id) > 0
                    AND 
                    (SELECT COALESCE(SUM(receipt_entry_inventories.quantity), 0) 
                     FROM receipt_entry_inventories 
                     WHERE receipt_entry_inventories.purchase_order_item_id = purchase_order_items.id) < purchase_order_items.quantity
                ');
            }
        }

        $purchaseOrderItems = $query->orderBy($this->sortBy, $this->sortDirection)->paginate();
        $deliveryStatsData = $this->getDeliveryStatistics();
        $deliveryStats = $deliveryStatsData['filtered'];
        $totalStats = $deliveryStatsData['total'];
        $hasFilters = $deliveryStatsData['hasFilters'];
        $deliveryStatuses = [
            'All' => 'All Statuses',
            'completed' => 'Fully Delivered',
            'partial' => 'Partially Delivered', 
            'pending' => 'Pending Delivery'
        ];

        return view('livewire.purchase-order-items.index', compact('purchaseOrderItems', 'deliveryStats', 'totalStats', 'hasFilters', 'deliveryStatuses'));
    }
}

<?php

namespace App\Http\Livewire\Collection;

use App\Enums\CollectionTransactionType;
use App\Models\CollectionTransaction;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Carbon\Carbon;

class CancelledTransactions extends Component
{
    use LivewireAlert, WithPagination;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => ''],
        'dateFilter' => ['except' => ''],
        'sortField' => ['except' => 'cancelled_at'],
        'sortDirection' => ['except' => 'desc']
    ];

    public $search;
    public $dateFilter = '';
    public $sortField = 'cancelled_at';
    public $sortDirection = 'desc';
    
    // Cached statistics properties
    private $statisticsCache = null;

    public function updatedSearch()
    {
        $this->resetPage();
        $this->clearStatisticsCache();
    }

    public function updatedDateFilter()
    {
        $this->resetPage();
        $this->clearStatisticsCache();
    }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
        $this->resetPage();
    }

    public function showDetails($transactionId)
    {
        return redirect()->route('collections.getCancelledTransactionDetails', $transactionId);
    }

    public function exportExcel()
    {
        // Implementation for Excel export
        $this->alert('info', 'Excel export feature coming soon!');
    }

    public function exportPdf()
    {
        // Implementation for PDF export
        $this->alert('info', 'PDF export feature coming soon!');
    }

    private function clearStatisticsCache()
    {
        $this->statisticsCache = null;
    }

    public function getCancelledTransactions()
    {
        $query = CollectionTransaction::query()
            ->with(['collection.customer', 'cancelTransaction.user'])
            ->where('type', CollectionTransactionType::CANCEL);

        // Apply search filter
        if ($this->search) {
            $query->where(function ($q) {
                $q->whereHas('cancelTransaction.user', function ($userQuery) {
                    $userQuery->where('name', 'LIKE', '%' . $this->search . '%');
                })
                ->orWhereHas('collection.customer', function ($customerQuery) {
                    $customerQuery->where('name', 'LIKE', '%' . $this->search . '%');
                })
                ->orWhere('id', 'LIKE', '%' . $this->search . '%');
            });
        }

        // Apply date filter
        if ($this->dateFilter) {
            switch ($this->dateFilter) {
                case 'today':
                    $query->whereDate('cancelled_at', Carbon::today())
                          ->whereNotNull('cancelled_at');
                    break;
                case 'week':
                    $query->whereBetween('cancelled_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])
                          ->whereNotNull('cancelled_at');
                    break;
                case 'month':
                    $query->whereMonth('cancelled_at', Carbon::now()->month)
                          ->whereYear('cancelled_at', Carbon::now()->year)
                          ->whereNotNull('cancelled_at');
                    break;
                case 'year':
                    $query->whereYear('cancelled_at', Carbon::now()->year)
                          ->whereNotNull('cancelled_at');
                    break;
            }
        }

        // Apply sorting
        switch ($this->sortField) {
            case 'customer':
                $query->join('collections', 'collection_transactions.collection_id', '=', 'collections.id')
                      ->join('customers', 'collections.customer_id', '=', 'customers.id')
                      ->orderBy('customers.name', $this->sortDirection)
                      ->select('collection_transactions.*');
                break;
            case 'amount':
                $query->orderBy('amount', $this->sortDirection);
                break;
            case 'cancelled_at':
            default:
                // Order by cancelled_at, but put null values at the end
                $query->orderByRaw('cancelled_at IS NULL, cancelled_at ' . $this->sortDirection);
                break;
        }

        return $query;
    }

    private function getStatistics()
    {
        if ($this->statisticsCache !== null) {
            return $this->statisticsCache;
        }

        // Use cache for better performance, cache for 5 minutes
        $cacheKey = "cancelled_transactions_stats_" . md5($this->search . $this->dateFilter);
        
        $this->statisticsCache = Cache::remember($cacheKey, 300, function () {
            $baseQuery = $this->getCancelledTransactions();
            
            // Clone the query for different calculations to avoid conflicts
            $totalTransactions = (clone $baseQuery)->count();
            $totalAmount = (clone $baseQuery)->sum('amount');
            
            // Today's cancellations
            $todayCancellations = CollectionTransaction::where('type', CollectionTransactionType::CANCEL)
                ->whereNotNull('cancelled_at')
                ->whereDate('cancelled_at', Carbon::today())
                ->count();

            return [
                'totalTransactions' => $totalTransactions,
                'totalAmount' => $totalAmount,
                'todayCancellations' => $todayCancellations
            ];
        });

        return $this->statisticsCache;
    }

    public function render()
    {
        $cancelledTransactions = $this->getCancelledTransactions()->paginate(10);
        $statistics = $this->getStatistics();

        return view('livewire.collection.cancelled-transactions', 
            array_merge([
                'cancelledTransactions' => $cancelledTransactions,
                'totalCancelledTransactionsAmount' => $statistics['totalAmount']
            ], $statistics)
        );
    }
}

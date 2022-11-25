<?php

namespace App\Http\Livewire\Collection;

use App\Models\Cart;
use App\Models\CollectionTransaction;
use App\Models\Debt;
use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class StatementOfAccounts extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'page' => ['except' => 1],
        'search' => ['except' => ''],
        'selectedFilter' => ['except' => ''],
        'selectedSalesperson' => ['except' => '']
    ];

    public $selectedSalesperson = 'All';

    public $selectedFilter = 'All';

    public $search;

    public $startDateRange;

    public $endDateRange;

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updated()
    {
        $this->resetPage();
    }

    public function render()
    {
        $salespersons = User::all()->except(1);

        $collectionTransactions = CollectionTransaction::searchCollectionTransactions($this->search)
            ->whereHasMorph('source', [Cart::class, Debt::class])
            ->when($this->selectedSalesperson != 'All', function ($query) {
                $query->whereHasMorph('source', [Cart::class], function ($query) {
                    $query->whereHas('salesman', function ($query) {
                        $query->where('name', $this->selectedSalesperson);
                    });
                });
            })->when($this->selectedFilter == 'Upcoming', function ($query) {
                $query->whereNotNull('due_date_at');
                $query->where('balance', '>', 0);
            })->when($this->selectedFilter == 'NoDate', function ($query) {
                $query->whereNull('due_date_at');
                $query->where('balance', '>', 0);
            })->when($this->startDateRange && $this->endDateRange, function ($query) {
                $query->whereDate('due_date_at', '>=', $this->startDateRange)
                    ->whereDate('due_date_at', '<=', $this->endDateRange);
            })->where('balance', '>', 0)
            ->orderBy('due_date_at')
            ->paginate();

        return view('livewire.collection.statement-of-accounts', compact('collectionTransactions', 'salespersons'));
    }
}

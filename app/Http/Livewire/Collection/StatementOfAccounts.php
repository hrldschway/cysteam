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
    ];

    public $selectedSalesperson = 'All';
    
    public $search;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $salespersons = User::all()->except(1);

        $collectionTransactions = CollectionTransaction::searchCollectionTransactions($this->search)
                    ->whereNotNull('due_date_at')
                    ->whereHasMorph('source', [Cart::class, Debt::class])
                    ->when($this->selectedSalesperson != 'All', function ($query) {
                        $query->whereHasMorph('source', [Cart::class], function ($query) {
                            $query->whereHas('salesman', function ($query) {
                                $query->where('name', $this->selectedSalesperson);
                            });
                        });
                    })->where('balance', '>', 0)
                    ->orderBy('due_date_at')
                    ->paginate();

        return view('livewire.collection.statement-of-accounts', compact('collectionTransactions', 'salespersons'));
    }
}

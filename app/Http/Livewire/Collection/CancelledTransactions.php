<?php

namespace App\Http\Livewire\Collection;

use App\Enums\CollectionTransactionType;
use App\Models\CollectionTransaction;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class CancelledTransactions extends Component
{
    use LivewireAlert, WithPagination;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => '']
    ];

    public $search;

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function getCancelledTransactions()
    {
        $cancelledTransactions = CollectionTransaction::where('type', CollectionTransactionType::CANCEL)
        ->where(function ($query) {
            $query->whereHas('cancelTransaction', function ($query) {
                $query->whereHas('user', function ($query) {
                    $query->where('name', 'LIKE', '%' . $this->search . '%');
                });
            })
            ->orWhereHas('collection', function ($query) {
                $query->whereHas('customer', function ($query) {
                    $query->where('name', 'LIKE', '%' . $this->search . '%');
                });
            });
        })
        ->orderByDesc('due_date_at');

        return $cancelledTransactions;
    }

    public function render()
    {
        $totalCancelledTransactionsAmount = $this->getCancelledTransactions()->sum('amount');
        $cancelledTransactions = $this->getCancelledTransactions()->paginate();

        return view('livewire.collection.cancelled-transactions', 
            compact(
                'cancelledTransactions',
                'totalCancelledTransactionsAmount'
            )
        );
    }
}

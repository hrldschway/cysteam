<?php

namespace App\Http\Livewire\Collection;

use App\Models\CollectionTransaction;
use Livewire\Component;
use Livewire\WithPagination;

class StatementOfAccounts extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;

    public function render()
    {
        $collectionTransactions = CollectionTransaction::whereNotNull('due_date_at')
        ->where('source_type', 'App\Models\Cart')
        ->orWhere('source_type', 'App\Models\Debt')
        ->where('balance', '>', 0)
        ->orderBy('due_date_at')
        ->paginate();

        return view('livewire.collection.statement-of-accounts', compact('collectionTransactions'));
    }
}

<?php

namespace App\Http\Livewire\Salespersons\Receivables;

use App\Models\CollectionGroup;
use App\Models\Salesperson;
use App\Traits\CustomWithPagination;
use Livewire\Component;
use App\Traits\AccountReceivableTrait;

class Index extends Component
{
    use CustomWithPagination, AccountReceivableTrait;

    protected $paginationTheme = 'bootstrap';

    public $salesperson;

    public $search;

    public $selectedCollectionGroup = 'All';

    public $startDateRange;

    public $endDateRange;

    protected $queryString = [
        'selectedCollectionGroup' => ['except' => 'All']
    ];

    public function mount($salespersonId)
    {
        $this->salesperson = Salesperson::find($salespersonId);
    }

    public function getSalespersonCollectionTransactions()
    {
        $collectionTransactions = $this->accountReceivables(
            $this->salesperson->id, 
            $this->selectedCollectionGroup,
            $this->startDateRange,
            $this->endDateRange,
            $this->search
        );

        return $collectionTransactions;
    }

    public function render()
    {
        $collectionGroups = CollectionGroup::whereHas('collectionTransactions', function ($query) {
            $query->whereHas('collection', function ($query) {
                $query->whereHas('customer', function ($query) {
                    $query->whereHas('salespersons');
                });
            });
        })->get();

        $collectionTransactions = $this->getSalespersonCollectionTransactions();

        return view('livewire.salespersons.receivables.index', compact('collectionGroups', 'collectionTransactions'));
    }
}

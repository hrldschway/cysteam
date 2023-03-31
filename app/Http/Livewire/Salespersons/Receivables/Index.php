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

    protected $queryString = [
        'search' => ['except' => ''],
        'page' => ['except' => 1],
        'selectedCollectionGroup' => ['except' => 'All'],
        'startDateRange' => ['except' => null],
        'endDateRange' => ['except' => null]
    ];

    public $salesperson;

    public $search;

    public $selectedCollectionGroup = 'All';

    public $startDateRange;

    public $endDateRange;

    public $isLoading = false;

    public function getListeners()
    {
        return [
            'updateRemarks' => '$refresh'
        ];
    }

    public function mount($salespersonId)
    {
        $this->salesperson = Salesperson::find($salespersonId);
    }

    public function getSalespersonCollectionTransactions()
    {
        $this->isLoading = true;
        $collectionTransactions = $this->accountReceivables(
            $this->salesperson->id, 
            $this->selectedCollectionGroup,
            $this->startDateRange,
            $this->endDateRange,
            $this->search
        );
        $this->isLoading = false;

        return $collectionTransactions;
    }

    public function close()
    {
      $this->startDateRange = null;
      $this->endDateRange = null;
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

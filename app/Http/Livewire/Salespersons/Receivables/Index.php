<?php

namespace App\Http\Livewire\Salespersons\Receivables;

use App\Models\CollectionGroup;
use App\Models\Salesperson;
use App\Traits\CustomWithPagination;
use Livewire\Component;
use App\Traits\AccountReceivableTrait;
use Illuminate\Http\Request;

class Index extends Component
{
    use CustomWithPagination, AccountReceivableTrait;

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'search' => ['except' => ''],
        'page' => ['except' => 1],
        'selectedCollectionGroup' => ['except' => 'All'],
        'start' => ['except' => null],
        'end' => ['except' => null]
    ];

    public $salesperson;

    public $search;

    public $selectedCollectionGroup = 'All';

    public $start;

    public $end;

    public $isLoading = false;

    public function getListeners()
    {
        return [
            'updateRemarks' => '$refresh'
        ];
    }

    public function mount(Request $request, $salespersonId)
    {
        $this->salesperson = Salesperson::find($salespersonId);
        $this->start = $request->start;
        $this->end = $request->end;
    }

    public function getSalespersonCollectionTransactions()
    {
        $this->isLoading = true;
        $collectionTransactions = $this->accountReceivables(
            $this->salesperson->id, 
            $this->selectedCollectionGroup,
            $this->start,
            $this->end,
            $this->search
        );
        $this->isLoading = false;

        return $collectionTransactions;
    }

    public function close()
    {
      $this->start = null;
      $this->end = null;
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

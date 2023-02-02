<?php

namespace App\Http\Livewire\Salespersons\Receivables;

use App\Models\Collection;
use App\Models\CollectionGroup;
use App\Models\CollectionTransaction;
use App\Models\Salesperson;
use Livewire\Component;

class Index extends Component
{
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
        $collectionTransactions = CollectionTransaction::where('balance', 0)
            ->whereHas('collection', function ($query) {
                $query->whereHas('customer', function ($query) {
                    $query->searchCustomers($this->search)
                        ->where('salesperson_id', $this->salesperson->id);
                });
            })->when($this->startDateRange && $this->endDateRange, function ($query) {
                $query->whereDate('created_at', '>=', $this->startDateRange)
                    ->whereDate('created_at', '<=', $this->endDateRange);
            })
            ->when($this->selectedCollectionGroup != 'All', function ($query) {
                $query->where('collection_group_id', $this->selectedCollectionGroup);
            })->orderByDesc('id')->paginate();
        

        return $collectionTransactions;
    }

    public function render()
    {

        $collectionGroups = CollectionGroup::whereHas('collectionTransactions')->get();

        $collectionTransactions = $this->getSalespersonCollectionTransactions();

        return view('livewire.salespersons.receivables.index', compact('collectionGroups', 'collectionTransactions'));
    }
}

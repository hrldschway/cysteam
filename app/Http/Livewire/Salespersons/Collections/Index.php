<?php

namespace App\Http\Livewire\Salespersons\Collections;

use App\Models\CollectionGroup;
use App\Models\CollectionTransaction;
use App\Models\Payment;
use App\Models\Salesperson;
use App\Traits\CustomWithPagination;
use Illuminate\Http\Request;
use Livewire\Component;

class Index extends Component
{
    use CustomWithPagination;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'page' => ['except' => 1],
        'search' => ['except' => ''],
        'selectedCollectionGroup' => ['except' => 'All'],
        'start' => ['except' => null],
        'end' => ['except' => null],
    ];

    public $search;
    public $salesperson;
    public $selectedCollectionGroup = 'All';
    public $start;
    public $end;

    public function mount(Request $request, $salespersonId)
    {
        $this->salesperson = Salesperson::find($salespersonId);
        $this->start = $request->start;
        $this->end = $request->end;
    }

    public function getSalespersonCollectionTransactions()
    {
        $customerIds = $this->salesperson->customers->pluck('id');

        $collectionTransactions = CollectionTransaction::join('collections', 'collections.id', '=', 'collection_transactions.collection_id')
            ->whereIn('collections.customer_id', $customerIds)
                ->when($this->start && $this->end, function ($query) {
                    $query->whereDate('collection_transactions.created_at', '>=', $this->start)
                        ->whereDate('collection_transactions.created_at', '<=', $this->end);
                })->where('collection_transactions.balance', '>', 0)
                    ->where('source_type', Payment::class)
                        ->whereHas('collection', function ($query) {
                            $query->whereHas('customer', function ($query) {
                                $query->searchCustomers($this->search);
                            });
                        })->when($this->selectedCollectionGroup != 'All', function ($query) {
                                $query->where('collection_transactions.collection_group_id', $this->selectedCollectionGroup);
                            })->select('*')->orderByDesc('collection_transactions.id')->paginate();
                            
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

        return view('livewire.salespersons.collections.index', compact('collectionGroups', 'collectionTransactions'));
    }
}

<?php

namespace App\Http\Livewire\Salespersons\Receivables;

use App\Models\Cart;
use App\Models\CollectionGroup;
use App\Models\CollectionTransaction;
use App\Models\Debt;
use App\Models\Payment;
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
        $customerIds = $this->salesperson->customers->pluck('id');

        $collectionTransactions = CollectionTransaction::join('collections', 'collections.id', '=', 'collection_transactions.collection_id')
            ->whereIn('collections.customer_id', $customerIds)
                ->when($this->startDateRange && $this->endDateRange, function ($query) {
                    $query->whereDate('collection_transactions.created_at', '>=', $this->startDateRange)
                        ->whereDate('collection_transactions.created_at', '<=', $this->endDateRange);
                })->whereHasMorph('source', [Cart::class, Debt::class])
                        ->whereHasMorph('source', [Cart::class], function ($query) {
                            $query->whereHas('salesperson', function ($query) {
                                $query->where('id', $this->salesperson->id);
                            });
                        })->where('collection_transactions.balance', '>', 0)
                    ->where('source_type', '!=', Payment::class)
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

        return view('livewire.salespersons.receivables.index', compact('collectionGroups', 'collectionTransactions'));
    }
}

<?php

namespace App\Http\Livewire\Collection;

use App\Exports\StatementOfAccountItemizedExport;
use App\Models\Collection;
use App\Models\CollectionTransaction;
use App\Models\Payment;
use Livewire\Component;
use Livewire\WithPagination;

class Transaction extends Component
{
    use WithPagination;

    protected $paginationTheme  = 'bootstrap';

    public $collectionId;

    public $selectedFilter = 'All';

    public $startDateRange;

    public $endDateRange;

    protected $queryString = [
        'selectedFilter' => ['except' => ''],
    ];

    protected function getListeners()
    {
        return [
            'updateRemarks' => '$refresh',
        ];
    }

    protected function getCollection()
    {
        return Collection::find($this->collectionId);
    }

    protected function getCollectionTransactionQuery()
    {
        $collectionTransactions =  CollectionTransaction::where('collection_id', $this->collectionId);
        if (checkIfValidDate($this->startDateRange) && checkIfValidDate($this->endDateRange)) {
            $collectionTransactions = $collectionTransactions
                ->whereBetween('created_at', [$this->startDateRange, $this->endDateRange]);
        }

        switch ($this->selectedFilter) {
            case 'payment':
                $collectionTransactions = $collectionTransactions->where('source_type', Payment::class);
                break;
            case 'unpaid':
                $collectionTransactions = $collectionTransactions->where('balance', '>', 0)
                    ->where('source_type', '!=', Payment::class);
                break;
        }

        return $collectionTransactions;
    }

    public function getCollectionTransactions()
    {
        return $this->getCollectionTransactionQuery()
            ->orderByDesc('id')->get();
    }

    public function confirmCancel($customerId, $collectionTransactionId)
    {
        return redirect()->route('collections.cancel', [$customerId, $collectionTransactionId]);
    }

    public function confirm($customerId, $collectionTransactionId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['customerId' => $customerId, 'collectionTransactionId' => $collectionTransactionId]);
    }

    public function generateStatementOfAccountItemizedExport()
    {
        if ($collection = $this->getCollection()) {
            return $statementOfAccountItemizedExport = (new StatementOfAccountItemizedExport)
                ->forCollection($collection)
                ->download('collection-' . $collection->id . '-statement-of-account-items.xlsx');
        }
    }

    public function mount($collectionId)
    {
        $this->collectionId = $collectionId;
    }

    public function render()
    {
        $collection = $this->getCollection();
        $collectionTransactions = $this->getCollectionTransactions();
        return view('livewire.collection.transaction', compact('collection', 'collectionTransactions'));
    }
}

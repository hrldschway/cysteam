<?php

namespace App\Http\Livewire\Collection;

use App\Exports\StatementOfAccountItemizedExport;
use App\Models\Collection;
use App\Models\CollectionTransaction;
use App\Models\Payment;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class Transaction extends Component
{
    use WithPagination;
    use LivewireAlert;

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

    protected function getCollection(): Collection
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
            if ($this->getCollectionTransactionQuery()->doesntExist()) {
                $this->alert('warning', 'Collection Transactions', [
                    'position' => 'center',
                    'timer' => 3000,
                    'toast' => false,
                    'text' => 'No selected collection transactions. Please check the filtered date or state.',
                ]);
            } else {
                return $statementOfAccountItemizedExport = (new StatementOfAccountItemizedExport)
                    ->forCollection($collection)->forState($this->selectedFilter)
                    ->forDates($this->startDateRange, $this->endDateRange)
                    ->download('collection-' . $collection->id . '-statement-of-account-items.xlsx');
            }
        } else {
            $this->alert('warning', 'Collection Transactions', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'No selected collection transactions. Please check the filtered date or state.',
            ]);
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

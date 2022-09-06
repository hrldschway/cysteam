<?php

namespace App\Http\Livewire\Collection;

use App\Enums\DocumentHistoryTypeEnum;
use App\Exports\StatementOfAccountItemizedExport;
use App\Jobs\NotifyUserOfCompletedDocumentHistoryExport;
use App\Models\Collection;
use App\Models\CollectionTransaction;
use App\Models\DocumentHistory;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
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

    public $pendingDocumentHistoryId, $completedDocumentHistoryDocumentLink, $pendingDocumentHistoryFilePath;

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

    public function checkPendingDocumentHistory($pendingDocumentHistoryId)
    {
        $pendingDocumentHistory = DocumentHistory::select('id', 'file_path')
            ->where('type', DocumentHistoryTypeEnum::STATEMENT_OF_ACCOUNT)
            ->where('id', $pendingDocumentHistoryId)->first();
        $this->pendingDocumentHistoryFilePath = object_get($pendingDocumentHistory, 'file_path');
        if ($this->pendingDocumentHistoryFilePath) {
            $this->completedDocumentHistoryDocumentLink = object_get($pendingDocumentHistory, 'document_link');
        }
    }

    protected function generateStatementOfAccountExport(Collection $collection)
    {
        $this->reset(['pendingDocumentHistoryId', 'completedDocumentHistoryDocumentLink', 'pendingDocumentHistoryFilePath']);

        $documentHistoryId = DB::transaction(function () use ($collection) {
            $documentHistory = new DocumentHistory([
                'name' => DocumentHistoryTypeEnum::STATEMENT_OF_ACCOUNT,
                'type' => DocumentHistoryTypeEnum::STATEMENT_OF_ACCOUNT,
                'is_done' => false,
            ]);
            $documentHistory->save();
            $documentHistory->name = DocumentHistoryTypeEnum::STATEMENT_OF_ACCOUNT
                . ' (' . $documentHistory->created_at->format('Y-m-d-H-i-s') . ')';
            $documentHistory->save();

            $statementOfAccountItemizedExportDispatch = (new StatementOfAccountItemizedExport)
                ->forCollection($collection)->forState($this->selectedFilter)
                ->forDates($this->startDateRange, $this->endDateRange)
                ->store($filePath = 'statement-of-accounts/statement-of-account-'
                    . $documentHistory->created_at->format('Y-m-d-H-i-s') . '.xlsx', 'public')
                ->chain([new NotifyUserOfCompletedDocumentHistoryExport($documentHistory)]);

            return $documentHistory->id;
        });

        $this->pendingDocumentHistoryId = $documentHistoryId;

        $this->alert('info', 'Statement of Account Export', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'Export has now started. Please wait for a while to finish the document.',
        ]);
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

    public function checkIfCanGenerateStatementOfAccountExport()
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
                if ($hasPendingStatementOfAccountExport = DocumentHistory::where('type', DocumentHistoryTypeEnum::STATEMENT_OF_ACCOUNT)
                    ->where('is_done', false)->exists()
                ) {
                    $this->alert('error', 'Statement of Account', [
                        'position' => 'center',
                        'timer' => 3000,
                        'toast' => false,
                        'text' => 'Currently have a pending statement of account export document. Please wait for it to finish before creating a new one.',
                    ]);
                } else {
                    $this->generateStatementOfAccountExport($collection);
                }
            }
        } else {
            $this->alert('warning', 'Collection Transactions', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The collection doesn\'t exists.',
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

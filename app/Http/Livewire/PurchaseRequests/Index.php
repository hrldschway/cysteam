<?php

namespace App\Http\Livewire\PurchaseRequests;

use App\Enums\DocumentHistoryTypeEnum;
use App\Enums\PurchaseRequestState;
use App\Exports\PurchaseRequestSummaryExport;
use App\Jobs\NotifyUserOfCompletedDocumentHistoryExport;
use App\Models\DocumentHistory;
use App\Models\PurchaseRequest;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use LivewireAlert;
    use WithPagination;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => 'All']
    ];

    public $search;
    public $selectedState;
    public $purchaseRequestStates;
    public $pendingDocumentHistoryId;
    public $completedDocumentHistoryDocumentLink;
    public $pendingDocumentHistoryFilePath;
    public $startDate, $endDate;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deletePurchaseRequest'
        ];
    }

    protected function getPurchaseRequestQuery()
    {
        $purchaseRequestQuery = PurchaseRequest::where('name', 'LIKE', '%' . $this->search . '%');
        if (in_array($this->selectedState, PurchaseRequestState::getValues())) {
            $purchaseRequestQuery = $purchaseRequestQuery->where('state', $this->selectedState);
        }
        if ($this->startDate && $this->endDate) {
            $purchaseRequestQuery = $purchaseRequestQuery->whereBetween('created_at', [$this->startDate, $this->endDate]);
        }
        return $purchaseRequestQuery;
    }

    protected function getPaginatedPurchaseRequests()
    {
        return $this->getPurchaseRequestQuery()
            ->orderByDesc('created_at')->orderBy('state')->paginate();
    }

    protected function getPendingDocumentHistoryId(): ?int
    {
        return object_get(DocumentHistory::select('id')
            ->where('type', DocumentHistoryTypeEnum::PURCHASE_REQUEST_SUMMARY)
            ->where('is_done', false)->first(), 'id');
    }

    protected function generatePurchaseRequestSummaryExport()
    {
        $this->reset(['pendingDocumentHistoryId', 'completedDocumentHistoryDocumentLink', 'pendingDocumentHistoryFilePath']);

        $documentHistoryId = DB::transaction(function () {
            $documentHistory = new DocumentHistory([
                'name' => DocumentHistoryTypeEnum::PURCHASE_REQUEST_SUMMARY,
                'type' => DocumentHistoryTypeEnum::PURCHASE_REQUEST_SUMMARY,
                'is_done' => false,
            ]);
            $documentHistory->save();
            $documentHistory->name = DocumentHistoryTypeEnum::PURCHASE_REQUEST_SUMMARY
                . ' (' . $documentHistory->created_at->format('Y-m-d-H-i-s') . ')';
            $documentHistory->save();

            $purchaseRequestSummaryPendingDispatch = (new PurchaseRequestSummaryExport)
                ->forState($this->selectedState)
                ->forDates($this->startDate, $this->endDate)
                ->store($filePath = 'purchase-request-summaries/purchase-requests-summary-'
                    . $documentHistory->created_at->format('Y-m-d-H-i-s') . '.xlsx', 'public')
                ->chain([new NotifyUserOfCompletedDocumentHistoryExport($documentHistory)]);

            return $documentHistory->id;
        });

        $this->pendingDocumentHistoryId = $documentHistoryId;

        $this->alert('info', 'Purchase Request Summary', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'Export has now started. Please wait for a while to finish the document.',
        ]);
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function checkIfCanGeneratePurchaseRequestSummaryExportDocument()
    {
        if ($this->startDate && $this->endDate) {
            if ($hasPendingPurchaseRequestSummaryExport = DocumentHistory::where('type', DocumentHistoryTypeEnum::PURCHASE_REQUEST_SUMMARY)
                ->where('is_done', false)->exists()
            ) {
                $this->alert('error', 'Purchase Request Summary', [
                    'position' => 'center',
                    'timer' => 3000,
                    'toast' => false,
                    'text' => 'Currently have a pending purchase request summary. Please wait for it to finish before creating a new one.',
                ]);
            } else {
                if ($this->getPurchaseRequestQuery()->exists()) {
                    $this->generatePurchaseRequestSummaryExport();
                } else {
                    $this->alert('warning', 'Purchase Request Summary', [
                        'position' => 'center',
                        'timer' => 3000,
                        'toast' => false,
                        'text' => 'No purchase requests found with the selected date and state.',
                    ]);
                }
            }
        } else {
            $this->alert('error', 'Purchase Request Summary', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'Please specify the starting date and ending date.',
            ]);
        }
    }

    public function checkPendingDocumentHistory($pendingDocumentHistoryId)
    {
        $pendingDocumentHistory = DocumentHistory::select('id', 'file_path')
            ->where('type', DocumentHistoryTypeEnum::PURCHASE_REQUEST_SUMMARY)
            ->where('id', $pendingDocumentHistoryId)->first();
        $this->pendingDocumentHistoryFilePath = object_get($pendingDocumentHistory, 'file_path');
        if ($this->pendingDocumentHistoryFilePath) {
            $this->completedDocumentHistoryDocumentLink = object_get($pendingDocumentHistory, 'document_link');
        }
    }

    public function updatedSelectedState()
    {
        $this->resetPage();
    }

    public function mount()
    {
        $this->purchaseRequestStates = PurchaseRequestState::getValues();
        $this->selectedState = PurchaseRequestState::IN_PROGRESS;
        $this->pendingDocumentHistoryId = $this->getPendingDocumentHistoryId();
    }

    public function delete(PurchaseRequest $purchaseRequest)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Purchase Request',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deletePurchaseRequest',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['purchaseRequest' => $purchaseRequest->id]
        ]);
    }

    public function deletePurchaseRequest($data)
    {
        if ($purchaseRequest = PurchaseRequest::find(Arr::get($data, 'data.purchaseRequest'))) {
            $purchaseRequest->delete();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The purchase request has been deleted.',
            ]);
        }
    }

    public function render()
    {
        $purchaseRequests = $this->getPaginatedPurchaseRequests();

        return view('livewire.purchase-requests.index', compact('purchaseRequests'));
    }
}

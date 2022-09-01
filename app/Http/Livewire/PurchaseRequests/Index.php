<?php

namespace App\Http\Livewire\PurchaseRequests;

use App\Enums\DocumentHistoryTypeEnum;
use App\Enums\PurchaseRequestState;
use App\Exports\PurchaseRequestSummaryExport;
use App\Jobs\NotifyUserOfCompletedDocumentHistoryExport;
use App\Models\DocumentHistory;
use App\Models\PurchaseRequest;
use Illuminate\Support\Facades\DB;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;
    use LivewireAlert;

    protected $paginationTheme = 'bootstrap';

    public $pendingDocumentHistoryId, $completedDocumentHistoryId;

    public $pendingDocumentHistoryFilePath;

    public $searchQuery;

    public $selectedState;

    public $purchaseRequestStates;

    public $startDate, $endDate;

    protected function getPurchaseRequestQuery()
    {
        $purchaseRequestQuery = PurchaseRequest::query();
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

    public function updateSearchQuery()
    {
        $this->resetPage();
    }

    public function generatePurchaseRequestSummary()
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
                $this->reset(['pendingDocumentHistoryId', 'completedDocumentHistoryId', 'pendingDocumentHistoryFilePath']);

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
            ->where('id', $pendingDocumentHistoryId)->first();
        $this->pendingDocumentHistoryFilePath = object_get($pendingDocumentHistory, 'file_path');
        if ($this->pendingDocumentHistoryFilePath) {
            $this->completedDocumentHistoryId = object_get($pendingDocumentHistory, 'id');
        }
    }

    public function previewDocument()
    {
        if ($documentHistory = DocumentHistory::find($this->completedDocumentHistoryId)) {
            $filePath = public_path() . '\\' . $documentHistory->file_path;

            if (!file_exists($filePath)) {
                $this->alert('error', 'Purchase Request Summary', [
                    'position' => 'center',
                    'timer' => 3000,
                    'toast' => false,
                    'text' => 'The purchase request summary document no longer exist.',
                ]);
            } else {
                return response()->download($filePath);
            }
        } else {
            $this->alert('error', 'Purchase Request Summary', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The purchase request summary document no longer exist.',
            ]);
        }
    }

    public function confirmDelete($purchaseRequestId)
    {
        session()->flash('status', 'Purchase request was deleted!');

        PurchaseRequest::find($purchaseRequestId)->delete();
    }

    public function confirm($purchaseRequestId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['purchaseRequestId' => $purchaseRequestId]);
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

    public function render()
    {
        $purchaseRequests = $this->getPaginatedPurchaseRequests();
        return view('livewire.purchase-requests.index', compact('purchaseRequests'));
    }
}

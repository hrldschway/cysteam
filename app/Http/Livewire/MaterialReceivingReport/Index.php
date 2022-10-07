<?php

namespace App\Http\Livewire\MaterialReceivingReport;

use App\Enums\DocumentHistoryTypeEnum;
use App\Exports\MaterialReceivingReportExport;
use App\Jobs\NotifyUserOfCompletedDocumentHistoryExport;
use App\Models\DocumentHistory;
use App\Models\PurchaseOrder;
use App\Models\PurchaseRequest;
use App\Models\ReceiptEntryInventory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use LivewireAlert;
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $selectedBatchNo, $selectedPurchaseOrderId, $selectedPurchaseRequestId, $selectedReceivedDate;

    public $pendingDocumentHistoryId, $completedDocumentHistoryDocumentLink;

    public $pendingDocumentHistoryFilePath;

    public $purchaseOrderIds, $purchaseRequestIds, $batches, $receivedDates;

    public $startDate, $endDate;

    protected function getReceiptEntryInventoriesQuery()
    {
        $receiptEntryInventories = ReceiptEntryInventory::query();
        if ($purchaseOrder = PurchaseOrder::find($this->selectedPurchaseOrderId)) {
            $purchaseOrderItemIds = $purchaseOrder->purchaseOrderItems()->select('id')->pluck('id');
            $receiptEntryInventories = $receiptEntryInventories->whereIn('purchase_order_item_id', $purchaseOrderItemIds);
        }
        if ($purchaseRequest = PurchaseRequest::find($this->selectedPurchaseRequestId)) {
            $purchaseOrder = PurchaseOrder::where('purchase_request_id', $purchaseRequest->id)->first();
            $purchaseOrderItemIds = $purchaseOrder->purchaseOrderItems()->select('id')->pluck('id');
            $receiptEntryInventories = $receiptEntryInventories->whereIn('purchase_order_item_id', $purchaseOrderItemIds);
        }
        if ($this->selectedBatchNo) {
            $selectedBatch = floatval($this->selectedBatchNo) ? $this->selectedBatchNo : null;
            $receiptEntryInventories = $receiptEntryInventories->where('batch', $selectedBatch);
        }
        if (checkIfValidDate($this->startDate) && checkIfValidDate($this->endDate)) {
            $receiptEntryInventories = $receiptEntryInventories
                ->whereBetween('received_at', [$this->startDate, $this->endDate]);
        }
        $receiptEntryInventories = $receiptEntryInventories->orderBy('purchase_order_item_id');
        return $receiptEntryInventories;
    }

    protected function getReceiptEntryInventories()
    {
        $receiptEntryInventories = $this->getReceiptEntryInventoriesQuery();
        return $receiptEntryInventories->paginate();
    }

    protected function getPurchaseOrderIds()
    {
        return PurchaseOrder::select('id')->pluck('id')->map(function ($purchaseOrderId) {
            return Str::padLeft($purchaseOrderId, 6, 0);
        });
    }

    public function getPurchaseRequestIds()
    {
        return PurchaseRequest::select('id')->pluck('id')->map(function ($purchaseRequestId) {
            return Str::padLeft($purchaseRequestId, 6, 0);
        });
    }

    protected function getBatchNos()
    {
        return ReceiptEntryInventory::selectRaw("DISTINCT(batch)")
            ->pluck('batch')->map(function ($batch) {
                if (!$batch) {
                    return 'No Defined Batch';
                }
                return $batch;
            });
    }

    protected function getReceivedDates()
    {
        return ReceiptEntryInventory::selectRaw('DISTINCT(received_at)')->pluck('received_at')
            ->map(function ($receivedDate) {
                if (!$receivedDate) {
                    return 'No Defined Received Date';
                }
                return $receivedDate;
            });
    }

    protected function getPendingDocumentHistoryId(): ?int
    {
        return object_get(DocumentHistory::select('id')
            ->where('type', DocumentHistoryTypeEnum::PURCHASE_REQUEST_SUMMARY)
            ->where('is_done', false)->first(), 'id');
    }

    public function checkIfCanGenerateMaterialReceivingReport()
    {
        if ($hasPendingMaterialReceivingReport = DocumentHistory::where('type', DocumentHistoryTypeEnum::MATERIAL_RECEIVING_REPORT_SUMMARY)
            ->where('is_done', false)->exists()
        ) {
            $this->alert('error', 'Material Receiving Report', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'Currently have a pending purchase request summary. Please wait for it to finish before creating a new one.',
            ]);
        } else {
            if ($this->getReceiptEntryInventoriesQuery()->exists()) {
                $this->generateMaterialReceivingReport();
            } else {
                $this->alert('warning', 'Material Receiving Report', [
                    'position' => 'center',
                    'timer' => 3000,
                    'toast' => false,
                    'text' => 'No receipt entry inventory to generate material receiving report with.',
                ]);
            }
        }
    }

    protected function generateMaterialReceivingReport()
    {
        $this->reset(['pendingDocumentHistoryId', 'completedDocumentHistoryDocumentLink', 'pendingDocumentHistoryFilePath']);

        $documentHistoryId = DB::transaction(function () {
            $documentHistory = new DocumentHistory([
                'name' => DocumentHistoryTypeEnum::MATERIAL_RECEIVING_REPORT_SUMMARY,
                'type' => DocumentHistoryTypeEnum::MATERIAL_RECEIVING_REPORT_SUMMARY,
                'is_done' => false,
            ]);
            $documentHistory->save();
            $documentHistory->name = DocumentHistoryTypeEnum::MATERIAL_RECEIVING_REPORT_SUMMARY
                . ' (' . $documentHistory->created_at->format('Y-m-d-H-i-s') . ')';
            $documentHistory->save();

            $selectedBatch = floatval($this->selectedBatchNo) ? $this->selectedBatchNo : null;

            $materialReceivingReportSummary = (new MaterialReceivingReportExport)
                ->forPurchaseRequest($this->selectedPurchaseRequestId)
                ->forPurchaseOrder($this->selectedPurchaseOrderId)
                ->forBatch($selectedBatch)->forDates($this->startDate, $this->endDate)
                ->store($filePath = 'material-receiving-reports/material-receiving-report-'
                    . $documentHistory->created_at->format('Y-m-d-H-i-s') . '.xlsx', 'public')
                ->chain([new NotifyUserOfCompletedDocumentHistoryExport($documentHistory)]);

            return $documentHistory->id;
        });

        $this->pendingDocumentHistoryId = $documentHistoryId;

        $this->alert('info', 'Material Receiving Report', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'Export has now started. Please wait for a while to finish the document.',
        ]);
    }

    public function checkPendingDocumentHistory($pendingDocumentHistoryId)
    {
        $pendingDocumentHistory = DocumentHistory::select('id', 'file_path')
            ->where('type', DocumentHistoryTypeEnum::MATERIAL_RECEIVING_REPORT_SUMMARY)
            ->where('id', $pendingDocumentHistoryId)->first();
        $this->pendingDocumentHistoryFilePath = object_get($pendingDocumentHistory, 'file_path');
        if ($this->pendingDocumentHistoryFilePath) {
            $this->completedDocumentHistoryDocumentLink = object_get($pendingDocumentHistory, 'document_link');
        }
    }

    public function resetDateRangeFilter()
    {
        $this->startDate = null;
        $this->endDate = null;
        $this->dispatchBrowserEvent('reset-date-range');
    }

    public function mount()
    {
        $this->batches = $this->getBatchNos();
        $this->purchaseOrderIds = $this->getPurchaseOrderIds();
        $this->purchaseRequestIds = $this->getPurchaseRequestIds();
        $this->receivedDates = $this->getReceivedDates();
    }

    public function render()
    {
        $receiptEntryInventories = $this->getReceiptEntryInventories();
        return view('livewire.material-receiving-report.index', compact('receiptEntryInventories'));
    }
}

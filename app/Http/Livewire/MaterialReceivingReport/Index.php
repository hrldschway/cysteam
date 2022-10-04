<?php

namespace App\Http\Livewire\MaterialReceivingReport;

use App\Enums\DocumentHistoryTypeEnum;
use App\Exports\MaterialReceivingReportExport;
use App\Exports\PurchaseRequestSummaryExport;
use App\Jobs\NotifyUserOfCompletedDocumentHistoryExport;
use App\Models\DocumentHistory;
use App\Models\ReceiptEntryInventory;
use Illuminate\Support\Facades\DB;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;

class Index extends Component
{
    use LivewireAlert;
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;

    public $pendingDocumentHistoryId, $completedDocumentHistoryDocumentLink;

    public $pendingDocumentHistoryFilePath;

    protected function getReceiptEntryInventoriesQuery()
    {
        return ReceiptEntryInventory::query();
    }

    protected function getReceiptEntryInventories()
    {
        $receiptEntryInventories = $this->getReceiptEntryInventoriesQuery();
        return $receiptEntryInventories->paginate();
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

            $materialReceivingReportSummary = (new MaterialReceivingReportExport)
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

    public function render()
    {
        $receiptEntryInventories = $this->getReceiptEntryInventories();
        return view('livewire.material-receiving-report.index', compact('receiptEntryInventories'));
    }
}

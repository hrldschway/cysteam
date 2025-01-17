<?php

namespace App\Jobs;

use App\Enums\DocumentHistoryTypeEnum;
use App\Http\Livewire\DocumentHistories\DocumentHistoryIndex;
use App\Models\DocumentHistory;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class NotifyUserOfCompletedDocumentHistoryExport implements ShouldQueue
{
  use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

  protected DocumentHistory $documentHistory;

  /**
   * Create a new job instance.
   *
   * @return void
   */
  public function __construct(DocumentHistory $documentHistory)
  {
    $this->documentHistory = $documentHistory->withoutRelations();
  }

  protected function getPrependFilePath(string $documentType)
  {
    $documentFilePath = '';

    switch ($documentType) {
      case DocumentHistoryTypeEnum::PURCHASE_REQUEST_SUMMARY:
        $documentFilePath = '/storage/purchase-request-summaries/purchase-requests-summary-';
        break;
      case DocumentHistoryTypeEnum::STATEMENT_OF_ACCOUNT:
        $documentFilePath = '/storage/statement-of-accounts/statement-of-account-';
        break;
      case DocumentHistoryTypeEnum::MATERIAL_RECEIVING_REPORT_SUMMARY:
        $documentFilePath = '/storage/material-receiving-reports/material-receiving-report-';
        break;
      case DocumentHistoryTypeEnum::REMAINING_PURCHASE_ORDER:
        $documentFilePath = '/storage/purchase-orders/remaining-purchase-order-';
        break;
    }

    return $documentFilePath;
  }

  /**
   * Execute the job.
   *
   * @return void
   */
  public function handle()
  {
    $this->documentHistory->is_done = true;
    $this->documentHistory->file_path = $this->getPrependFilePath($this->documentHistory->type)
      . $this->documentHistory->created_at->format('Y-m-d-H-i-s') . '.xlsx';
    $this->documentHistory->save();
  }
}

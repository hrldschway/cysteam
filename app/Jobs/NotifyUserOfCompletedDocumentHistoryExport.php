<?php

namespace App\Jobs;

use App\Models\DocumentHistory;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Carbon;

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

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $this->documentHistory->is_done = true;
        $this->documentHistory->file_path = '/storage/purchase-request-summaries/purchase-requests-summary-'
            . $this->documentHistory->created_at->format('Y-m-d-H-i-s') . '.xlsx';
        $this->documentHistory->save();
    }
}

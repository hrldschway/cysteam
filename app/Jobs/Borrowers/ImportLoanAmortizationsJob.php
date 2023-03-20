<?php

namespace App\Jobs\Borrowers;

use App\Imports\Borrowers\LoanAmortizationsImport;
use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ImportLoanAmortizationsJob implements ShouldQueue
{
    use Batchable, Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private $uploadFile;
    private $userId;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($uploadFile, $userId)
    {
        $this->uploadFile = $uploadFile;
        $this->userId = $userId;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        return (
            (new LoanAmortizationsImport())->forUserId($this->userId)
        )->queue($this->uploadFile);
    }
}

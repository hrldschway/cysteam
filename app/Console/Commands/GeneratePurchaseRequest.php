<?php

namespace App\Console\Commands;

use App\Enums\PurchaseRequestDateRange;
use App\Traits\PurchaseRequestable;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class GeneratePurchaseRequest extends Command
{
    use PurchaseRequestable;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'generate:purchase-request';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate purchase request based on the number of weeks.';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        foreach(PurchaseRequestDateRange::getValues() as $key => $dateRange) {
            $this->info('Create purchase request for ' . Str::lower($dateRange) . ' to ' . Carbon::now()->format('F j, Y'));
            $responseData = json_decode($this->createPurchaseRequest($dateRange)->content(), true);
            $this->newLine();
            
            if($responseData['type'] == 'error') {
                $this->error($responseData['message']);
            } else {
                $this->info($responseData['message']);
            }

            if ($key !== array_key_last(PurchaseRequestDateRange::getValues())) {
                $this->newLine(1);
            }
        }
    }
}

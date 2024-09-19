<?php

namespace App\Console\Commands;

use App\Enums\ClientPaymentStatus;
use App\Models\SubscriptionPayment;
use Carbon\Carbon;
use Illuminate\Console\Command;

class AutomateSubscriptionPaymentAlert extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'subscription-payment:generate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate subscription bill.';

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
        $subscriptionPayment = new SubscriptionPayment();
        $subscriptionPayment->due_date = Carbon::parse(now())->format('Y-m-01');
        $subscriptionPayment->payment_status = ClientPaymentStatus::PENDING;
        $subscriptionPayment->save();
    
        $this->info('Monthly subscription payment was successfully generated.');
    }
}

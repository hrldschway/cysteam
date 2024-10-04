<?php

namespace App\Console\Commands;

use App\Enums\ClientPaymentStatus;
use App\Enums\CompanyDetailType;
use App\Models\CompanyDetail;
use App\Models\SubscriptionPayment;
use Carbon\Carbon;
use Illuminate\Console\Command;

class AutomateSubscriptionDeactivation extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'subscription:deactivate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Deactivation of subscription due to unsettled payment.';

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
        $subscriptionPayment = SubscriptionPayment::whereMonth('due_date', Carbon::parse(now())->format('m'))
            ->whereYear('due_date', Carbon::parse(now())->format('Y'))->first();

        if ($subscriptionPayment->payment_status == ClientPaymentStatus::PENDING || $subscriptionPayment->payment_status == ClientPaymentStatus::REJECTED) {
            if ($companyDetail = CompanyDetail::where('type', CompanyDetailType::SUBSCRIPTION)->first()) {
                $companyDetail->content = 'Deactivated';
                $companyDetail->save();
            } else {
                $companyDetail = new CompanyDetail();
                $companyDetail->type = CompanyDetailType::SUBSCRIPTION;
                $companyDetail->content = 'Deactivated';
                $companyDetail->save();
            }
    
            $this->info('Monthly subscription payment was successfully deactivated.');
        } elseif ($subscriptionPayment->payment_status == ClientPaymentStatus::FOR_APPROVAL) {
            $this->info('The client\'s payment are currently under review.');
        } else {
            $this->info('The client settled their payment on time.');
        }
    }
}

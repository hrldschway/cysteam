<?php

namespace App\Console\Commands;

use App\Models\Payable;
use App\Models\PayableTransaction;
use Illuminate\Console\Command;

class PayableBalanceMaintenance extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'payables:payable-balance-maintenance';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update payabkle balance';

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
        $payables = Payable::all();

        foreach ($payables as $payable) {
            $add = PayableTransaction::where('payable_id', $payable->id)->where('type', 'add')->get();
            $payment = PayableTransaction::where('payable_id', $payable->id)->where('type', 'payment')->get();
            $payableBalance = $add->sum('amount') - $payment->sum('amount');
			$payable->balance = max($payableBalance, 0);
			if (!$payable->save()) {
				dd($payable->getErrors());  // getErrors() may vary based on your implementation
			}
        }
        
    }
}

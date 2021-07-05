<?php

namespace App\Console\Commands;

use App\Models\Payable;
use App\Models\Supplier;
use App\Models\Vendor;
use Illuminate\Console\Command;

class GeneratePayable extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'payables:generate-payable';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate payables from supplier and vendor.';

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
        $suppliers = Supplier::whereDoesntHave('payable')->get();

        foreach ($suppliers as $supplier) {
            $payable = new Payable();
            $payable->partner_type = get_class($supplier);
            $payable->partner_id = $supplier->id;
            $payable->balance = 0;
            $payable->last_payment = 0;
            $payable->last_payment_at = now();
            $payable->save();
        }
        
        $vendors = Vendor::whereDoesntHave('payable')->get();

        foreach ($vendors as $vendor) {
            $payable = new Payable();
            $payable->partner_type = get_class($vendor);
            $payable->partner_id = $vendor->id;
            $payable->balance = 0;
            $payable->last_payment = 0;
            $payable->last_payment_at = now();
            $payable->save();
        }

        if ($suppliers->count() || $vendors->count()) {
            $this->info('Generated payables from suppliers/vendors.');
        } else {
            $this->info('No supplier/vendor need to generate payable.');
        }
    }
}

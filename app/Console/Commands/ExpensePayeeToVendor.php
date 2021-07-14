<?php

namespace App\Console\Commands;

use App\Models\Expense;
use App\Models\Vendor;
use Illuminate\Console\Command;

class ExpensePayeeToVendor extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'vendors:generate-from-expenses-payees';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate vendors from expenses payees.';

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
        $expenses = Expense::whereNotNull('payee')->get();

        foreach ($expenses as $expense) {
            $vendor = Vendor::where('name', $expense->payee)->exists();
            
            if (!$vendor) {
                $vendor = new Vendor();
                $vendor->name = $expense->payee;
                $vendor->save();
            } elseif ($vendor) {
                $vendor = Vendor::where('name', $expense->payee)->first();
            }

            $expense->vendor_id = $vendor->id;
            $expense->save();
        }

        $this->info('Generated vendors from expenses payees.');
    }
}

<?php

namespace App\Console\Commands;

use App\Models\Expense;
use App\Models\Supplier;
use Illuminate\Console\Command;

class GenerateSupplierFromExpensePayee extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'generate:supplier-from-expense-payee';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate supplier from payee of expenses';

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
            $supplier = Supplier::where('name', $expense->payee)->exists();
            
            if (!$supplier) {
                $supplier = new Supplier();
                $supplier->name = $expense->payee;
                $supplier->save();
            } elseif ($supplier) {
                $supplier = Supplier::where('name', $expense->payee)->first();
            }

            $expense->supplier_id = $supplier->id;
            $expense->save();
        }

        $this->info('Generated suppliers from payee of expenses.');
    }
}

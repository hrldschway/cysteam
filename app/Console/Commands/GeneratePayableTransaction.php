<?php

namespace App\Console\Commands;

use App\Models\Expense;
use App\Models\PayableTransaction;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class GeneratePayableTransaction extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'generate:payable-transactions';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate payable transactions from old expenses.';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    private function getExpenses()
    {
        return Expense::with('supplier', 'supplier.payable')
            ->whereHas('supplier')
            ->where('is_submitted', false)
            ->orderBy('id')->get();
    }

    private function processExpenses($expenses)
    {
        try {
            DB::beginTransaction();
            $this->withProgressBar($expenses, function($expense) {
                $supplier = $expense->supplier;
                if($supplier) {
                    if($supplier->payable) {
                        $payableTransaction = PayableTransaction::firstOrNew([
                            'payable_id' => $supplier->payable->id,
                            'source_type' => get_class($expense),
                            'source_id' => $expense->id,
                            'amount' => $expense->amount ?? 0,
                        ]);

                        if(!object_get($payableTransaction, 'id', false)) {
                            $payable = $supplier->payable;
                            $payable->balance += $expense->amount ?? 0;
                            $payable->save();
                        }

                        $payableTransaction->balance = $expense->amount ?? 0;
                        $payableTransaction->type = 'add';
                        $payableTransaction->save();

                        $expense->is_submitted = true;
                        $expense->save();
                    }
                }  
            });
            DB::commit();
        } catch(\Throwable $th) {
            DB::rollback();
            throw $th;
        }
    }

    public function handle()
    {
        $expenses = $this->getExpenses();
        if(!count($expenses)) {
            return $this->info('No expenses needed to generate payable transaction.');
        }
        $this->confirm('Generate payable transactions for ' . count($expenses) . ' expenses?');
        $this->processExpenses($expenses);
        $this->newLine();
        $this->info('Payable transactions for expenses was generated.');
    }
}

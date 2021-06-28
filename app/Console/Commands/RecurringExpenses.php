<?php

namespace App\Console\Commands;

use App\Enums\RecurringOption;
use App\Models\Expense;
use Carbon\Carbon;
use Illuminate\Console\Command;

class RecurringExpenses extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'expenses:recurring-expenses';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate recurring expenses';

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
        $expenses = Expense::where('is_recurring', 1)
                            ->where('recurring_end_at', NULL)
                            ->orWhere('recurring_end_at', '>=', Carbon::today())
                            ->get();

        foreach ($expenses as $expense) {
            if ($expense->recurring_date == RecurringOption::FIRST_DAY() && Carbon::today()->format('Y-m-d') == Carbon::today()->firstOfMonth()->format('Y-m-d')) {
                $this->generateRecurringExpense($expense);
            } 
            
            if ($expense->recurring_date == RecurringOption::HALF_MONTHLY() && Carbon::today()->format('Y-m-d') == Carbon::today()->firstOfMonth()->addDays(14)->format('Y-m-d')) {
                $this->generateRecurringExpense($expense);
            } 
            
            if ($expense->recurring_date == RecurringOption::LAST_DAY() && Carbon::today()->format('Y-m-d') == Carbon::today()->lastOfMonth()->format('Y-m-d')) {
                $this->generateRecurringExpense($expense);
            }
        }
    }

    public function generateRecurringExpense($expense)
    {
        $months = Carbon::parse($expense->date_expense)->diffInMonths(Carbon::today());
                
        $recurringExpense = new Expense($expense->getOriginal());
        $recurringExpense->date_expense = Carbon::parse($expense->date_expense)->addMonth($months)->format('Y-m-d');
        $recurringExpense->is_recurring = 0;
        $recurringExpense->recurring_date = NULL;
        $recurringExpense->recurring_end_at = NULL;
        $recurringExpense->expense_id = $expense->id;
        $recurringExpense->save();
    }
}

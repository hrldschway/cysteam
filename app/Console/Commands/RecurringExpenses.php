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
        // $expenses = Expense::where('is_recurring', 1)->get();
        $expenses = Expense::where('is_recurring', 1)
                            ->where('recurring_end_at', NULL)
                            ->orWhere('recurring_end_at', '>=', Carbon::today())
                            ->get();

        // dd($expenses);

        $today = Carbon::today();
        // dump($today->format('Y-m-d') == Carbon::today()->endOfMonth()->format('Y-m-d'));
        dump(Carbon::today()->format('Y-m-d') == $today->lastOfMonth()->format('Y-m-d'));
        foreach ($expenses as $recurring) {
            // dump($recurring->recurring_date);
            if ($recurring->recurring_date == RecurringOption::FIRST_DAY() && $today->format('Y-m-d') == $today->firstOfMonth()->format('Y-m-d')) {
                dump('First day ' . $recurring->id);
            } elseif ($recurring->recurring_date == RecurringOption::HALF_MONTHLY() && $today->format('Y-m-d') == $today->firstOfMonth()->addDays(14)->format('Y-m-d')) {
                dump('15th ' . $recurring->id);
            } elseif ($recurring->recurring_date == RecurringOption::LAST_DAY() && $today->format('Y-m-d') == $today->lastOfMonth()->format('Y-m-d')) {
                dump('Last day ' . $recurring->id);
            }
        }
        
        dd($expenses);
    }
}

<?php

namespace App\Console\Commands;

use App\Models\ChartOfAccount;
use App\Services\AccountTypeService;
use Illuminate\Console\Command;

class FillChartOfAccountParents extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'parent-account-types:fill';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create parent account types.';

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
    public function handle(AccountTypeService $accountTypeService)
    {
        $accountTypeService->fillChartOfAccountParents();

        $this->table(['Parent Account Type', 'Created at'], ChartOfAccount::all(['name', 'created_at'])->toArray());
    }
}

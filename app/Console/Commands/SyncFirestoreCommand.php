<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\Firebase\SyncFirestoreService;

class SyncFirestoreCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sync:firestore';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Process items with is_sync set to false and sync them to Firestore';

	private $syncFirestoreService;

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct(SyncFirestoreService $syncFirestoreService)
	{
		parent::__construct();
		$this->syncFirestoreService = $syncFirestoreService;
	}

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
	{
		$this->syncFirestoreService->processPendingItems();
		$this->info('Processed items with is_sync set to false and synced them to Firestore');
	}

}

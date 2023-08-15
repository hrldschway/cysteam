<?php

namespace App\Console\Commands;

use App\Models\SyncFirestore;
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
        $this->info('Fetching for unsync items...');
        $unsyncItems = SyncFirestore::where('is_sync', false)
            ->with('source')->get();

        if (!$unsyncItems->count()) {
            return $this->info('No unsync items found.');
        }

        $progressBar = $this->output->createProgressBar($unsyncItems->count());
        foreach ($unsyncItems as $unsyncItem) {
            $this->syncFirestoreService->processUnsyncItem($unsyncItem);
            $progressBar->advance();
        }
        $progressBar->finish();

        $this->newLine();
        $this->info('Finished syncing data to firestore.');
    }
}

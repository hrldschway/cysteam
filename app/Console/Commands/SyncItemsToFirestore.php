<?php

namespace App\Console\Commands;

use App\Models\ToSyncItem;
use App\Traits\FirestoreTrait;
use Illuminate\Console\Command;
use Kreait\Firebase\Firestore;

class SyncItemsToFirestore extends Command
{
    use FirestoreTrait;

    protected $database;
    protected $firestore;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sync:items-to-firestore';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync prepared items to firestore';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct(Firestore $firestore)
    {
        parent::__construct();

        $this->database = app('firebase.database');

        $this->firestore = $firestore;
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $toSyncItems = ToSyncItem::where('is_done', false)->get();

        if(!count($toSyncItems)) {
            return $this->info('No items needed to be synced to firestore.');
        }

        foreach ($toSyncItems as $toSyncItem) {
            $this->updateItemInFirestore($toSyncItem->item);

            $toSyncItem->is_done = true;
            $toSyncItem->save();
        }

        $this->newLine();
        $this->info('Completed synching items to firestore.');
    }
}

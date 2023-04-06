<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Item;
use App\Traits\Firestore\ItemFirestoreTrait;
use Kreait\Firebase\Firestore;

class FirebaseItemJob extends Command
{
    // Reference: https://firebase-php.readthedocs.io/en/latest/realtime-database.html
    // https://firebase-php.readthedocs.io/en/stable/cloud-firestore.html
    // https://cloud.google.com/php/grpc#macos
    // https://firebase.google.com/docs/firestore/quickstart#php

    use ItemFirestoreTrait;
	
	protected $database;
	
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'firebase:app-items';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create items in firebase relatime database for apps connected';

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
        if ($this->confirm('Do you want to synchronize your items to firestore?', true)) {
            $this->withProgressBar($items = Item::where('is_available', true)->get(), function (Item $item) {
                $this->updateItemInFirestore($item);
            });
        }
        $this->newLine();
        $this->info('The items has been synchronized to firestore.');
    }
}

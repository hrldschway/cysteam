<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Item;
use Kreait\Firebase\Firestore;

class FirebasePosAppTransactionJob extends Command
{
    // Reference: https://firebase-php.readthedocs.io/en/latest/realtime-database.html
    // https://firebase-php.readthedocs.io/en/stable/cloud-firestore.html
    // https://cloud.google.com/php/grpc#macos
    // https://firebase.google.com/docs/firestore/quickstart#php

    protected $database;
    protected $firestore;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'firebase:get-pos-app-transactions';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Get POS App transactions';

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
			$firestoreDatabase = $this->firestore->database();
			$userId = 1;
			$transactions = $firestoreDatabase->collection("sprintydigital/bestlife/counters/$userId/transactions");
			$query = $transactions->where('state', '=', 'pick up'); // get documents with pic up state only
			$snapshot = $query->documents();

			foreach ($snapshot as $document) {
				if ($document->exists()) {
					$cart = $document->data();

					// Todo: recreate this document to carts and cart_items table

					// mark as completed so this document will not be pick up by this command
					$cart['state'] = "completed";
					$itemRef = $firestoreDatabase->collection("sprintydigital/bestlife/counters/$userId/transactions");
					$itemRef->document($document->id())->set($cart);
				}
			}
			
			return "Transactions sync to main system";
    }
}

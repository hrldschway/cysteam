<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Kreait\Firebase\Firestore;
use App\Models\NotServedItem;

class FirestoreGetNotServedItems extends Command
{
    // Reference: https://firebase-php.readthedocs.io/en/latest/realtime-database.html
    // https://firebase-php.readthedocs.io/en/stable/cloud-firestore.html
    // https://cloud.google.com/php/grpc#macos
    // https://firebase.google.com/docs/firestore/quickstart#php

    protected $firestore;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'firebase:get-not-served-items';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Get not served items from firestore';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct(Firestore $firestore)
    {
        parent::__construct();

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
        $query = $firestoreDatabase->collection('sprintydigital/' . env('BUSINESS_CODE') . '/not-serve-items');
        $snapshot = $query->documents();

        foreach ($snapshot as $document) {
			$item = $document->data();
			$notServedItem = new NotServedItem();
			$notServedItem->document_id = $document->id();
			$notServedItem->item_id = $item['id'];
			$notServedItem->user_id = $item['user_id'] ?? null;
			$notServedItem->not_served_at = $item['not_served_at'] ?? now();

			$notServedItem->save();

			$firestoreDatabase->collection('sprintydigital/' . env('BUSINESS_CODE') . '/not-serve-items')->document($document->id())->delete();
			break;
        }

        return 1;
    }
}
<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Item;
use Kreait\Firebase\Firestore;

class FirebaseItemJob extends Command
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
        $firestoreDatabase = $this->firestore->database();

        $items = Item::all();
        foreach ($items as $item) {
            $category_id = null;
            $category_name = '';
            if ($item->category) {
                $category_id = $item->category->id;
                $category_name = $item->category->name;
            }

            $myItem = [
                "id" => $item->id,
                "display_name" => $item->name,
				"name" => strtolower($item->name),
                "item_code" => $item->item_code,
                "price" => $item->price,
                "price_with_tax" => $item->price_with_tax,
                "quantity" => 0,
                "updated_at" => date($item->updated_at),
                "category_id"=> $category_id,
                "category_name"=> $category_name
            ];

            $docRef = $firestoreDatabase->collection('sprintydigital')->document(env('BUSINESS_CODE'))->collection('items')->document($item->id);
            $snapshot = $docRef->snapshot();
            if (!$snapshot->exists()) {
                $firestoreDatabase->collection('sprintydigital/' . env('BUSINESS_CODE') . '/items')->document($item->id)->set($myItem);
            }
        }

        // Search collection by id
        // $itemRef = $firestoreDatabase->collection('bestlife/items/1');

        // Update document
        // $itemRef->document('item')->set([
        // 	"name" => "edit name"
        // ]);

        return "Items sync to firebase";
    }
}

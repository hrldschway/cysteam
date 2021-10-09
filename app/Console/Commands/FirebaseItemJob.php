<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Item;
use Kreait\Firebase\Firestore;
use App\Traits\FirestoreTrait;
class FirebaseItemJob extends Command
{
    // Reference: https://firebase-php.readthedocs.io/en/latest/realtime-database.html
    // https://firebase-php.readthedocs.io/en/stable/cloud-firestore.html
    // https://cloud.google.com/php/grpc#macos
    // https://firebase.google.com/docs/firestore/quickstart#php

	use FirestoreTrait;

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
		$input = $this->getInput();

        $firestoreDatabase = $this->firestore->database();

        $items = Item::where('id', 106)->get(); //all();
        foreach ($items as $item) {

			$this->updateItemInFirestore($item);
            // $category_id = null;
            // $category_name = '';
			// $variants = [];
			// $modefiers = [];

            // if ($item->category) {
            //     $category_id = $item->category->id;
            //     $category_name = $item->category->name;
            // }

			// $queryName = strtolower(trim($item->name));

			// foreach ($item->itemVariants as $itemVariant) {
			// 	array_push($variants, [
			// 		"id" => $itemVariant->id,
			// 		"name" => $itemVariant->variant->name,
			// 		"acronym" => $itemVariant->variant->acronym,
			// 		"price" => $itemVariant->price
			// 	]);
			// }

			// foreach ($item->modifiers as $modifier) {
			// 	$modifierItems = [];
			// 	foreach ($modifier->modifierItems as $modifierItem) {
			// 		array_push($modifierItems, [
			// 			"id" => $modifierItem->id,
			// 			"item_id" => $modifierItem->item->id,
			// 			"name" => $modifierItem->item->name,
			// 			"quantity" => $modifierItem->quantity,
			// 			"price" => $modifierItem->price,
			// 		]);
			// 	}

			// 	$modefier = [
			// 		"name" => $modifier,
			// 		"items" => $modifierItems
			// 	];

			// 	array_push($modefiers, $modefier);
			// }

            // $myItem = [
            //     "id" => $item->id,
            //     "query_name" => $queryName,
            //     "name" => $item->name,
            //     "item_code" => $item->item_code,
            //     "price" => $item->price,
            //     "price_with_tax" => $item->price_with_tax,
            //     "category_id"=> $category_id,
            //     "category_name"=> $category_name,
			// 	"variants" => $variants,
            // ];

            // $docRef = $firestoreDatabase->collection('sprintydigital')->document(env('BUSINESS_CODE'))->collection('items')->document($item->id);
            // $snapshot = $docRef->snapshot();
            // if (!$snapshot->exists() || $input['action'] == 'yes') {
            //     $firestoreDatabase->collection('sprintydigital/' . env('BUSINESS_CODE') . '/items')->document($item->id)->set($myItem);
            // }
        }

        return "Items sync to firebase";
    }

	private function getInput(): array
    {
        return [
            'action' => $this->choice('Do you want to force update the items in firestore?', ['yes', 'no'])
        ];
    }
}

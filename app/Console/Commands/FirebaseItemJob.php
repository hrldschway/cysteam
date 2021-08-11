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

		$items = Item::all()->take(5);
		foreach ($items as $item) {
			$category_id = null;
			if ($item->category) {
				$category_id = $item->category->id;
			}

			$myItem = [
				"id" => $item->id,
				"name" => $item->name,
				"item_code" => $item->item_code,
				"price" => $item->price,
				"quantity" => 1,
				"updated_at" => date($item->updated_at),
				"category_id"=> $category_id
			];
			$firestoreDatabase->collection('sprintydigital/bestlife/items')->document($item->id)->set($myItem);
		}

		// Search collection by id
		// $itemRef = $firestoreDatabase->collection('bestlife/items/1');
		
		// Update document
		// $itemRef->document('item')->set([
		// 	"name" => "edit name"
		// ]);

		// $itemRef = $firestoreDatabase->collection('sprintydigital/bestlife/counters');

		// $checkout = [
		// 	"customer_id" => 1,
		// 	"items" => [
		// 			[
		// 					"item_id" => 1,
		// 					"price" => 10,
		// 					"quantity" => 5
		// 			],
		// 			[
		// 					"item_id" => 2,
		// 					"price" => 11,
		// 					"quantity" => 15
		// 			]
		// 	],
		// 	"sales" => [
		// 			"gross_amount" => 100,
		// 			"discounts" => [
		// 					[
		// 							"discount" => 5,
		// 							"discount_from" => "15%",
		// 							"discount_id" => 1
		// 					],
		// 					[
		// 							"discount" => 5,
		// 							"discount_from" => "Senior Citizen",
		// 							"discount_id" => 2
		// 					]
		// 			],
		// 			"vat_amount" => 90,
		// 			"total_amount" => 90
		// 	],
		// 	"payment" => [
		// 			"payment_type" => "cash",
		// 			"amount" => 1000,
		// 			"change" => 50
		// 	],
		// 	"state" => "pick up",
		// 	"created_at" => now()
		// ];

		// $userId = 1;
		// $itemRef->document("$userId/transactions/cart1")->set($checkout);
		// $itemRef->document("$userId/transactions/cart2")->set($checkout);
		
		return "Items sync to firebase";
	}
}

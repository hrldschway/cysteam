<?php

namespace App\Services\Firebase;

use App\Models\Item;
use App\Models\SyncFirestore;
use App\Models\SalespersonItem;
use App\Services\Firebase\FirebaseService;
use App\Traits\Firestore\ItemFirestoreTrait;
use App\Traits\Firestore\SalespersonFirestoreTrait;

class SyncFirestoreService
{
	use ItemFirestoreTrait, SalespersonFirestoreTrait;

	private $firebaseService;

	public function __construct(FirebaseService $firebaseService)
	{
		$this->firebaseService = $firebaseService;
	}

	public function create(array $data)
	{
		return SyncFirestore::create($data);
	}

	public function findBySource($source)
	{
		return $source->syncFirestores;
	}

	public function update(SyncFirestore $syncFirestore, array $data)
	{
		return $syncFirestore->update($data);
	}

	public function delete(SyncFirestore $syncFirestore)
	{
		return $syncFirestore->delete();
	}

	public function processPendingItems()
	{
		$pendingItems = SyncFirestore::where('is_sync', false)
			->with('source')->limit(50)->get();

		foreach ($pendingItems as $pendingItem) {
			switch ($pendingItem->source_type) {
				case Item::class:
					$this->syncItemInFirestore($pendingItem, 'items');
					break;
				case SalespersonItem::class:
					$salespersonItemPath = (string) 'salespersons/' . $pendingItem->source_id . '/items';
					$this->syncSalespersonInFirestore($pendingItem, 'salespersons');
					$this->syncItemInFirestore($pendingItem, $salespersonItemPath);
					break;
			}
		}
		dd('end');

		// $firebaseService = new FirebaseService;
		// foreach ($pendingItems as $pendingItem) {
		// 	switch ($pendingItem->source_type) {
		// 		case 'App\Models\SalespersonItem':
		// 			// $salespersonItem = SalespersonItem::find($pendingItem->source_id);

		// 			// $item = Item::find($salespersonItem->item->id);
		// 			// if (!$item) {
		// 			// 	break;
		// 			// }

		// 			// if ($salespersonItem) {
		// 			// 	$path = "salespersons/$salespersonItem->salesperson_id/items";
		// 			// } else {
		// 			// 	$salespersonItem = DB::select('SELECT * FROM salesperson_items id = ? ORDER by id DESC', [$pendingItem->source_id]);

		// 			// 	if (!$salespersonItem) {
		// 			// 		break;
		// 			// 	}

		// 			// 	$path = "salespersons/$salespersonItem[0]['salesperson_id']/items";
		// 			// }

		// 			// $isExist = $firebaseService->getFirestoreDocument("$path/$item->id", $item->id);
		// 			// if ($pendingItem->event === 'create' || $pendingItem->event === 'update') {
		// 			// 	if (empty($isExist)) {
		// 			// 		$this->createItemInFirestore($item, $path);
		// 			// 	} else {
		// 			// 		$this->updateItemInFirestore($item, $path);
		// 			// 	}
		// 			// } else {
		// 			// 	$this->deleteItemInFirestore($pendingItem->source_id, $path);
		// 			// }
		// 			// break;
		// 		case 'App\Models\CustomerSalesperson':
		// 			$customerSalesperson = CustomerSalesperson::find($pendingItem->source_id);
		// 			if (!$customerSalesperson) {
		// 				break;
		// 			}

		// 			$isExist = $firebaseService->getFirestoreDocument("salespersons/" . $customerSalesperson->salesperson->id, $customerSalesperson->customer->id);

		// 			if ($pendingItem->event === 'create' || $pendingItem->event === 'update') {
		// 				$data = [
		// 					'id' => [
		// 						'integerValue' => $customerSalesperson->customer->id
		// 					],
		// 					'name' => [
		// 						'stringValue' => $customerSalesperson->customer->name
		// 					],
		// 					'query_name' => [
		// 						'stringValue' => $customerSalesperson->customer->name
		// 					],
		// 					'email' => [
		// 						'stringValue' => $customerSalesperson->customer->email ?? ''
		// 					],
		// 					'contact_number' => [
		// 						'stringValue' => $customerSalesperson->customer->contact_number ?? ''
		// 					],
		// 					'credit_limit' => [
		// 						'doubleValue' => (float)$customerSalesperson->customer->credit_limit ?? 0
		// 					],
		// 					'salesperson_name' => [
		// 						'stringValue' => $customerSalesperson->salesperson->user->name
		// 					],
		// 					'salesperson_user_id' => [
		// 						'integerValue' => $customerSalesperson->salesperson->user->id
		// 					],
		// 					'points' => [
		// 						'integerValue' => $customerSalesperson->customer->points
		// 					]
		// 				];

		// 				if (empty($isExist)) {
		// 					$firebaseService->createFirestoreDocument("salespersons/" . $customerSalesperson->salesperson->id . "/customers", $customerSalesperson->customer->id, $data);
		// 				} else {
		// 					$firebaseService->updateFirestoreDocument("salespersons/" . $customerSalesperson->salesperson->id . "/customers", $customerSalesperson->customer->id, $data);
		// 				}
		// 			} elseif ($pendingItem->event === 'delete') {
		// 				if (!empty($isExist)) {
		// 					$firebaseService->deleteFirestoreDocument("salespersons/" . $customerSalesperson->salesperson->id . "/customers", $customerSalesperson->customer->id);
		// 				}
		// 			}
		// 			break;
		// 		case 'App\Models\Customer':
		// 			$customer = Customer::find($pendingItem->source_id);
		// 			if (!$customer) {
		// 				break;
		// 			}

		// 			$isExist = $firebaseService->getFirestoreDocument("customers", $customer->id);

		// 			if ($pendingItem->event === 'create' || $pendingItem->event === 'update') {
		// 				$data = [
		// 					'id' => [
		// 						'integerValue' => $customer->id
		// 					],
		// 					'name' => [
		// 						'stringValue' => $customer->name
		// 					],
		// 					'query_name' => [
		// 						'stringValue' => $customer->name
		// 					],
		// 					'email' => [
		// 						'stringValue' => $customer->email ?? ''
		// 					],
		// 					'contact_number' => [
		// 						'stringValue' => $customer->contact_number ?? ''
		// 					],
		// 					'credit_limit' => [
		// 						'doubleValue' => (float)$customer->credit_limit ?? 0
		// 					],
		// 					'points' => [
		// 						'integerValue' => (float) 0
		// 					],
		// 				];

		// 				if (empty($isExist)) {
		// 					$firebaseService->createFirestoreDocument("customers", $customer->id, $data);
		// 				} else {
		// 					$firebaseService->updateFirestoreDocument("customers", $customer->id, $data);
		// 				}
		// 			} elseif ($pendingItem->event === 'delete') {
		// 				if (!empty($isExist)) {
		// 					$firebaseService->deleteFirestoreDocument("customers", $customer->id);
		// 				}
		// 			}
		// 			break;
		// 	}

		// 	$pendingItem->is_sync = true;
		// 	$pendingItem->save();
		// }
	}
}

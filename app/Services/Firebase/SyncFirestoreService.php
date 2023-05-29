<?php

namespace App\Services\Firebase;

use App\Models\SyncFirestore;
use App\Models\CustomerSalesperson;
use App\Traits\Firestore\ItemFirestoreTrait;
use App\Models\Item;
use App\Models\Salesperson;
use App\Services\Firebase\FirebaseService;
use App\Models\SalespersonItem;
use Illuminate\Support\Facades\DB;

class SyncFirestoreService
{
	use ItemFirestoreTrait;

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
		$pendingItems = SyncFirestore::where('is_sync', false)->limit(50)->get();

		$firebaseService = new FirebaseService;
		foreach ($pendingItems as $pendingItem) {
			switch($pendingItem->source_type) {
				case 'App\Models\Item':
					$item = Item::find($pendingItem->source_id);
					if(!$item) {
						break;
					}

					$isExist = $firebaseService->getFirestoreDocument("items/$item->id", $item->id);
					$path = 'items';

					if ($pendingItem->event === 'create' || $pendingItem->event === 'update') {
						if (empty($isExist)) {
							$this->createItemInFirestore($item, $path);
						}else{
							$this->updateItemInFirestore($item, $path);
						}
					}else{
						$this->deleteItemInFirestore($pendingItem->source_id, $path);
					}
				break;
				case 'App\Models\SalespersonItem':
					$item = Item::find($pendingItem->source_id);
					if(!$item) {
						break;
					}

					$salespersonItem = SalespersonItem::find($pendingItem->source_id);

					if ($salespersonItem) {
						$path = "salespersons/$salespersonItem->salesperson_id/items";
					}else{
						$salespersonItem = DB::select('SELECT * FROM salesperson_items id = ? ORDER by id DESC', [$pendingItem->source_id]);

						if (!$salespersonItem) {
							break;
						}

						$path = "salespersons/$salespersonItem[0]['salesperson_id']/items";
					}
					
					$isExist = $firebaseService->getFirestoreDocument("salespersons/$salespersonItem->salesperson_id/items/$item->id", $item->id);
					if ($pendingItem->event === 'create' || $pendingItem->event === 'update') {
						if (empty($isExist)) {
							$this->createItemInFirestore($item, $path);
						}else{
							$this->updateItemInFirestore($item, $path);
						}
					}else{
						$this->deleteItemInFirestore($pendingItem->source_id, $path);
					}
				break;
				case 'App\Models\CustomerSalesperson':
					$customerSalesperson = CustomerSalesperson::find($pendingItem->source_id);
					if (!$customerSalesperson) {
						break;
					}
					
					$isExist = $firebaseService->getFirestoreDocument("salespersons/" . $customerSalesperson->salesperson->id, $customerSalesperson->customer->id);

					if ($pendingItem->event === 'create' || $pendingItem->event === 'update') {
						$data = [
							'id' => [
								'integerValue' => $customerSalesperson->customer->id
							],
							'name' => [
								'stringValue' => $customerSalesperson->customer->name
							],
							'query_name' => [
								'stringValue' => $customerSalesperson->customer->name
							],
							'email' => [
								'stringValue' => $customerSalesperson->customer->email ?? ''
							],
							'contact_number' => [
								'stringValue' => $customerSalesperson->customer->contact_number ?? ''
							],
							'credit_limit' => [
								'doubleValue' => (float)$customerSalesperson->customer->credit_limit ?? 0
							],
							'salesperson_name' => [
								'stringValue' => $customerSalesperson->salesperson->user->name
							],
							'salesperson_user_id' => [
								'integerValue' => $customerSalesperson->salesperson->user->id
							]
						];

						if (empty($isExist)) {
							$firebaseService->createFirestoreDocument("salespersons/" . $customerSalesperson->salesperson->id ."/customers", $customerSalesperson->customer->id, $data);
						}else{
							$firebaseService->updateFirestoreDocument("salespersons/" . $customerSalesperson->salesperson->id ."/customers", $customerSalesperson->customer->id, $data);
						}
					}elseif ($pendingItem->event === 'delete') {
						if (!empty($isExist)) {
							$firebaseService->deleteFirestoreDocument("salespersons/" . $customerSalesperson->salesperson->id ."/customers", $customerSalesperson->customer->id);
						}
					}
				break;
			}

			$pendingItem->is_sync = true;
			$pendingItem->save();
		}
	}
}

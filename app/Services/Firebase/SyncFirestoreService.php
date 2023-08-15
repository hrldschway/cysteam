<?php

namespace App\Services\Firebase;

use App\Models\Customer;
use App\Models\CustomerSalesperson;
use App\Models\Item;
use App\Models\SyncFirestore;
use App\Models\SalespersonItem;
use App\Services\Firebase\FirebaseService;
use App\Traits\Firestore\CustomerFirestoreTrait;
use App\Traits\Firestore\ItemFirestoreTrait;
use App\Traits\Firestore\SalespersonFirestoreTrait;

class SyncFirestoreService
{
	use CustomerFirestoreTrait, ItemFirestoreTrait, SalespersonFirestoreTrait;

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
				case Customer::class:
					$this->syncCustomerInFirestore($pendingItem, 'customers');
					break;
				case CustomerSalesperson::class:
					$this->syncSalespersonInFirestore($pendingItem, 'salespersons');
					$salesperson = $this->getSourceSalesperson($pendingItem);
					$salespersonCustomerPath = (string) 'salespersons/' . $salesperson->id . '/customers';
					$this->syncCustomerInFirestore($pendingItem, $salespersonCustomerPath);
					break;
				case Item::class:
					$this->syncItemInFirestore($pendingItem, 'items');
					break;
				case SalespersonItem::class:
					$this->syncSalespersonInFirestore($pendingItem, 'salespersons');
					$salesperson = $this->getSourceSalesperson($pendingItem);
					$salespersonItemPath = (string) 'salespersons/' . $salesperson->id . '/items';
					$this->syncItemInFirestore($pendingItem, $salespersonItemPath);
					break;
			}
		}
	}
}

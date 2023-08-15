<?php

namespace App\Services\Firebase;

use App\Models\Customer;
use App\Models\CustomerSalesperson;
use App\Models\Item;
use App\Models\Salesperson;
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

	public function processUnsyncItem(SyncFirestore $unsyncItem)
	{
		switch ($unsyncItem->source_type) {
			case Customer::class:
				$this->syncCustomerInFirestore($unsyncItem, 'customers');
				break;
			case CustomerSalesperson::class:
				$this->syncSalespersonInFirestore($unsyncItem, 'salespersons');
				$salesperson = $this->getSourceSalesperson($unsyncItem);
				$salespersonCustomerPath = (string) 'salespersons/' . $salesperson->id . '/customers';
				$this->syncCustomerInFirestore($unsyncItem, $salespersonCustomerPath);
				break;
			case Item::class:
				$this->syncItemInFirestore($unsyncItem, 'items');
				break;
			case Salesperson::class:
				$this->syncSalespersonInFirestore($unsyncItem, 'salespersons');
				break;
			case SalespersonItem::class:
				$this->syncSalespersonInFirestore($unsyncItem, 'salespersons');
				$salesperson = $this->getSourceSalesperson($unsyncItem);
				$salespersonItemPath = (string) 'salespersons/' . $salesperson->id . '/items';
				$this->syncItemInFirestore($unsyncItem, $salespersonItemPath);
				break;
		}
	}
}

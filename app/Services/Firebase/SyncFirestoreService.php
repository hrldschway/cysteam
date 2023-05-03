<?php

namespace App\Services\Firebase;

use App\Models\SyncFirestore;
use App\Traits\Firestore\ItemFirestoreTrait;
use App\Models\Item;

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
		$pendingItems = SyncFirestore::where('is_sync', false)->limit(10)->get();

		foreach ($pendingItems as $pendingItem) {
			
			switch($pendingItem->source_type) {
				case 'App\Models\Item':
					$item = Item::find($pendingItem->source_id);

					if ($pendingItem->event === 'create') {
						$this->createItemInFirestore($item);
					}elseif ($pendingItem->event === 'update') {
						$this->updateItemInFirestore($item);
					}elseif ($pendingItem->event === 'delete') {
						// todo: Use bd query to get deleted item
						// $this->deleteItemInFirestore($item);
					}
					break;
			}

			$pendingItem->is_sync = true;
			$pendingItem->save();
		}
	}

}

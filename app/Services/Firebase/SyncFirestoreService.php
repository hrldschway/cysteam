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
		$pendingItems = SyncFirestore::where('id', 8)->where('event', 'update')->get(); //where('is_sync', false)->limit(45)->get();

		foreach ($pendingItems as $pendingItem) {
			if ($pendingItem->event === 'create' || $pendingItem->event === 'update') {
				$item = Item::find($pendingItem->source_id);
			}

			switch($pendingItem->source_type) {
				case 'App\Models\Item':
					if ($pendingItem->event === 'create') {
						$this->createItemInFirestore($item);
					}elseif ($pendingItem->event === 'update') {
						$this->updateItemInFirestore($item);
					}elseif ($pendingItem->event === 'delete') {
						$this->deleteItemInFirestore($pendingItem->source_id);
					}
					break;
			}

			$pendingItem->is_sync = true;
			$pendingItem->save();
		}
	}

}

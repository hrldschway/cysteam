<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\Item;
use App\Models\Size;
use App\Traits\Firestore\ItemFirestoreTrait;
use App\Traits\ItemPreparationTrait;
use Illuminate\Support\Str;
use App\Services\Firebase\SyncFirestoreService;

class ItemObserver
{
    use ItemFirestoreTrait;
    use ItemPreparationTrait;

	private $syncFirestoreService;

	public function __construct(SyncFirestoreService $syncFirestoreService)
    {
        $this->syncFirestoreService = $syncFirestoreService;
    }

    public function created(Item $item)
    {
    if (config('app.app_enabled') == 1 && config('app.business_code')) {
			$data = [
				'source_id' => $item->id,
				'source_type' => get_class($item),
				'event' => 'create',
				'is_sync' => false,
			];
	
			$this->syncFirestoreService->create($data);
	
            // $this->createItemInFirestore($item);
            $this->itemPreparation($item);
        }
    }

    public function updated(Item $item)
    {
    if (config('app.app_enabled') == 1 && config('app.business_code')) {
			$data = [
				'source_id' => $item->id,
				'source_type' => get_class($item),
				'event' => 'update',
				'is_sync' => false,
			];
	
			$this->syncFirestoreService->create($data);

            // $this->updateItemInFirestore($item);
            $this->itemPreparation($item);
        }
    }

    /**
     * Handle the Item "deleted" event.
     *
     * @param  \App\Models\Item  $item
     * @return void
     */
    public function deleted(Item $item)
    {
        if (config('app.app_enabled') == 1 && config('app.business_code')) {
			$data = [
				'source_id' => $item->id,
				'source_type' => get_class($item),
				'event' => 'delete',
				'is_sync' => false,
			];
	
			$this->syncFirestoreService->create($data);
        }
    }

    public function belongsToManyAttached(string $relationName, Item $item, array $sizeIds)
    {
        if (config('app.app_enabled') == 1 && config('app.business_code')) {
            $data = [
                'source_id' => $item->id,
                'source_type' => get_class($item),
                'event' => 'update',
                'is_sync' => false,
            ];
            $this->syncFirestoreService->create($data);
        }
    }

    public function belongsToManyDetached(string $relationName, Item $item, array $sizeIds)
    {
        if (config('app.app_enabled') == 1 && config('app.business_code')) {
            $data = [
                'source_id' => $item->id,
                'source_type' => get_class($item),
                'event' => 'update',
                'is_sync' => false,
            ];
            $this->syncFirestoreService->create($data);
        }
    }
}

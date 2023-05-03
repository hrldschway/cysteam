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
        if (env('APP_ENABLED') == 1 && env('BUSINESS_CODE')) {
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
        if (env('APP_ENABLED') == 1 && env('BUSINESS_CODE')) {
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
    	//    if (env('APP_ENABLED') == 1 && env('BUSINESS_CODE') && $this->checkIfItemExistsInFirestore($item)) {
		if (env('APP_ENABLED') == 1 && env('BUSINESS_CODE')) {
			$data = [
				'source_id' => $item->id,
				'source_type' => get_class($item),
				'event' => 'delete',
				'is_sync' => false,
			];
	
			$this->syncFirestoreService->create($data);
            $this->deleteItemInFirestore($item);
        }
    }

    public function belongsToManyAttached(string $relationName, Item $item, array $sizeIds)
    {
        if (env('APP_ENABLED') == 1 && env('BUSINESS_CODE') && $this->checkIfItemExistsInFirestore($item)) {
            $relationshipClassBasename = Str::replace(' ', '', Str::title(Str::singular($relationName)));
            switch ($relationshipClassBasename) {
                case class_basename(Size::class):
                    $this->attachItemSizesInFirestore($item, $sizeIds);
                    break;
            }
        }
    }

    public function belongsToManyDetached(string $relationName, Item $item, array $sizeIds)
    {
        if (env('APP_ENABLED') == 1 && env('BUSINESS_CODE') && $this->checkIfItemExistsInFirestore($item)) {
            $relationshipClassBasename = Str::replace(' ', '', Str::title(Str::singular($relationName)));
            switch ($relationshipClassBasename) {
                case class_basename(Size::class):
                    $this->detachItemSizesInFirestore($item, $sizeIds);
                    break;
            }
        }
    }
}

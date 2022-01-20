<?php declare(strict_types = 1);

namespace App\Observers;

use App\Models\Item;
use App\Models\ItemPreparation;
use App\Traits\FirestoreTrait;

class ItemObserver
{
    use FirestoreTrait;

    public function updated(Item $item)
    {
        if (env('APP_ENABLED') == 1) {
            $this->updateItemInFirestore($item);

            $itemPreparation = new ItemPreparation();
            $itemPreparation->source_id = $item->id;
            $itemPreparation->source_type = get_class($item);
            $itemPreparation->is_done = false;
            $itemPreparation->save();
        }
    }

    public function created(Item $item)
    {
        if (env('APP_ENABLED') == 1) {
            $this->updateItemInFirestore($item);

            $itemPreparation = new ItemPreparation();
            $itemPreparation->source_id = $item->id;
            $itemPreparation->source_type = get_class($item);
            $itemPreparation->is_done = false;
            $itemPreparation->save();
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
        if (env('APP_ENABLED') == 1) {
            $this->deleteItemInFirestore($item);
        }
    }
}

<?php declare(strict_types = 1);

namespace App\Observers;

use App\Models\Item;
use App\Models\ItemPreparation;
use App\Traits\FirestoreTrait;
use App\Traits\ItemPreparationTrait;

class ItemObserver
{
    use FirestoreTrait, ItemPreparationTrait;

    public function updated(Item $item)
    {
        if (env('APP_ENABLED') == 1) {
            $this->updateItemInFirestore($item);

            $this->itemPreparation($item);
        }
    }

    public function created(Item $item)
    {
        if (env('APP_ENABLED') == 1) {
            $this->updateItemInFirestore($item);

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
        if (env('APP_ENABLED') == 1) {
            $this->deleteItemInFirestore($item);
        }
    }
}

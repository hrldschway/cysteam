<?php declare(strict_types = 1);

namespace App\Observers;

use App\Models\Item;
use App\Traits\FirestoreTrait;

class ItemObserver
{
    use FirestoreTrait;

    public function updated(Item $item)
    {
        if (env('APP_ENABLED') == 1) {
            $this->updateItemInFirestore($item);
        }
    }

    public function created(Item $item)
    {
        if (env('APP_ENABLED') == 1) {
            $this->updateItemInFirestore($item);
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

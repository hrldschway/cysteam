<?php declare(strict_types = 1);

namespace App\Observers;

use App\Enums\ItemHistoryType;
use App\Models\Item;
use App\Models\ItemPreparation;
use App\Traits\FirestoreTrait;
use App\Traits\ItemHistoryTrait;
use App\Traits\ItemPreparationTrait;

class ItemObserver
{
    use ItemHistoryTrait;
    use FirestoreTrait;
    use ItemPreparationTrait;

    public function updated(Item $item)
    {
        if (env('APP_ENABLED') == 1) {
            $this->updateItemInFirestore($item);
            $this->itemPreparation($item);
        }

        $this->generateItemHistory($item, ItemHistoryType::PRICE());
    }

    public function created(Item $item)
    {
        if (env('APP_ENABLED') == 1) {
            $this->updateItemInFirestore($item);
            $this->itemPreparation($item);
        }
        $this->generateItemHistory($item, ItemHistoryType::PRICE(), null, true);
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

<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\Item;
use App\Traits\FirestoreTrait;
use App\Traits\ItemHistoryTrait;
use App\Traits\ItemPreparationTrait;
use Illuminate\Support\Arr;

class ItemObserver
{
    use ItemHistoryTrait;
    use FirestoreTrait;
    use ItemPreparationTrait;

    private function generateItemHistory(Item $item)
    {
        $previousPrice = applyTax(Arr::get($item->getOriginal(), 'price', 0));
        $updatedPrice = applyTax(Arr::get($item->getDirty(), 'price', 0));
        $this->generateItemPriceHistory($item, $previousPrice, $updatedPrice);
    }

    public function created(Item $item)
    {
        if (env('APP_ENABLED') == 1) {
            $this->updateItemInFirestore($item);
            $this->itemPreparation($item);
        }
        $this->generateItemHistory($item);
    }

    public function updated(Item $item)
    {
        if (env('APP_ENABLED') == 1) {
            $this->updateItemInFirestore($item);
            $this->itemPreparation($item);
        }
        $this->generateItemHistory($item);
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

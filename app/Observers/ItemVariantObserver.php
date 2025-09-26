<?php

namespace App\Observers;

use App\Models\ItemPreparation;
use App\Models\ItemVariant;
use App\Traits\ItemPreparationTrait;

class ItemVariantObserver
{
    use ItemPreparationTrait;

    /**
     * Handle the ItemVariant "created" event.
     *
     * @param  \App\Models\ItemVariant  $itemVariant
     * @return void
     */
    public function created(ItemVariant $itemVariant)
    {
    if (config('app.app_enabled') == 1) {
            $this->itemPreparation($itemVariant);
        }
    }

    /**
     * Handle the ItemVariant "updated" event.
     *
     * @param  \App\Models\ItemVariant  $itemVariant
     * @return void
     */
    public function updated(ItemVariant $itemVariant)
    {
    if (config('app.app_enabled') == 1) {
            $this->itemPreparation($itemVariant);
        }
    }

    /**
     * Handle the ItemVariant "deleted" event.
     *
     * @param  \App\Models\ItemVariant  $itemVariant
     * @return void
     */
    public function deleted(ItemVariant $itemVariant)
    {
    if (config('app.app_enabled') == 1) {
            $this->itemPreparation($itemVariant);
        }
    }
}

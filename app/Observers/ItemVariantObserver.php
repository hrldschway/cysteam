<?php

namespace App\Observers;

use App\Models\ItemPreparation;
use App\Models\ItemVariant;

class ItemVariantObserver
{
    /**
     * Handle the ItemVariant "created" event.
     *
     * @param  \App\Models\ItemVariant  $itemVariant
     * @return void
     */
    public function created(ItemVariant $itemVariant)
    {
        if (env('APP_ENABLED') == 1) {
            $itemPreparation = new ItemPreparation();
            $itemPreparation->source_id = $itemVariant->id;
            $itemPreparation->source_type = get_class($itemVariant);
            $itemPreparation->is_done = false;
            $itemPreparation->save();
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
        if (env('APP_ENABLED') == 1) {
            $itemPreparation = new ItemPreparation();
            $itemPreparation->source_id = $itemVariant->id;
            $itemPreparation->source_type = get_class($itemVariant);
            $itemPreparation->is_done = false;
            $itemPreparation->save();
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
        //
    }

    /**
     * Handle the ItemVariant "restored" event.
     *
     * @param  \App\Models\ItemVariant  $itemVariant
     * @return void
     */
    public function restored(ItemVariant $itemVariant)
    {
        //
    }

    /**
     * Handle the ItemVariant "force deleted" event.
     *
     * @param  \App\Models\ItemVariant  $itemVariant
     * @return void
     */
    public function forceDeleted(ItemVariant $itemVariant)
    {
        //
    }
}

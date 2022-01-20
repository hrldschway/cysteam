<?php

namespace App\Observers;

use App\Models\ItemPreparation;
use App\Models\ModifierItem;

class ModifierItemObserver
{
    /**
     * Handle the ModifierItem "created" event.
     *
     * @param  \App\Models\ModifierItem  $modifierItem
     * @return void
     */
    public function created(ModifierItem $modifierItem)
    {
        if (env('APP_ENABLED') == 1) {
            $itemPreparation = new ItemPreparation();
            $itemPreparation->source_id = $modifierItem->id;
            $itemPreparation->source_type = get_class($modifierItem);
            $itemPreparation->is_done = false;
            $itemPreparation->save();
        }
    }

    /**
     * Handle the ModifierItem "updated" event.
     *
     * @param  \App\Models\ModifierItem  $modifierItem
     * @return void
     */
    public function updated(ModifierItem $modifierItem)
    {
        if (env('APP_ENABLED') == 1) {
            $itemPreparation = new ItemPreparation();
            $itemPreparation->source_id = $modifierItem->id;
            $itemPreparation->source_type = get_class($modifierItem);
            $itemPreparation->is_done = false;
            $itemPreparation->save();
        }
    }

    /**
     * Handle the ModifierItem "deleted" event.
     *
     * @param  \App\Models\ModifierItem  $modifierItem
     * @return void
     */
    public function deleted(ModifierItem $modifierItem)
    {
        //
    }

    /**
     * Handle the ModifierItem "restored" event.
     *
     * @param  \App\Models\ModifierItem  $modifierItem
     * @return void
     */
    public function restored(ModifierItem $modifierItem)
    {
        //
    }

    /**
     * Handle the ModifierItem "force deleted" event.
     *
     * @param  \App\Models\ModifierItem  $modifierItem
     * @return void
     */
    public function forceDeleted(ModifierItem $modifierItem)
    {
        //
    }
}

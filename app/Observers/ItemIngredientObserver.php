<?php

namespace App\Observers;

use App\Models\ItemIngredient;
use App\Models\ItemPreparation;

class ItemIngredientObserver
{
    /**
     * Handle the ItemIngredient "created" event.
     *
     * @param  \App\Models\ItemIngredient  $itemIngredient
     * @return void
     */
    public function created(ItemIngredient $itemIngredient)
    {
        if (env('APP_ENABLED') == 1) {
            $itemPreparation = new ItemPreparation();
            $itemPreparation->source_id = $itemIngredient->id;
            $itemPreparation->source_type = get_class($itemIngredient);
            $itemPreparation->is_done = false;
            $itemPreparation->save();
        }
    }

    /**
     * Handle the ItemIngredient "updated" event.
     *
     * @param  \App\Models\ItemIngredient  $itemIngredient
     * @return void
     */
    public function updated(ItemIngredient $itemIngredient)
    {
        if (env('APP_ENABLED') == 1) {
            $itemPreparation = new ItemPreparation();
            $itemPreparation->source_id = $itemIngredient->id;
            $itemPreparation->source_type = get_class($itemIngredient);
            $itemPreparation->is_done = false;
            $itemPreparation->save();
        }
    }

    /**
     * Handle the ItemIngredient "deleted" event.
     *
     * @param  \App\Models\ItemIngredient  $itemIngredient
     * @return void
     */
    public function deleted(ItemIngredient $itemIngredient)
    {
        //
    }

    /**
     * Handle the ItemIngredient "restored" event.
     *
     * @param  \App\Models\ItemIngredient  $itemIngredient
     * @return void
     */
    public function restored(ItemIngredient $itemIngredient)
    {
        //
    }

    /**
     * Handle the ItemIngredient "force deleted" event.
     *
     * @param  \App\Models\ItemIngredient  $itemIngredient
     * @return void
     */
    public function forceDeleted(ItemIngredient $itemIngredient)
    {
        //
    }
}

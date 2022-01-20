<?php

namespace App\Observers;

use App\Models\ItemPreparation;
use App\Models\Modifier;

class ModifierObserver
{
    /**
     * Handle the Modifier "created" event.
     *
     * @param  \App\Models\Modifier  $modifier
     * @return void
     */
    public function created(Modifier $modifier)
    {
        //
    }

    /**
     * Handle the Modifier "updated" event.
     *
     * @param  \App\Models\Modifier  $modifier
     * @return void
     */
    public function updated(Modifier $modifier)
    {
        if (env('APP_ENABLED') == 1) {
            $itemPreparation = new ItemPreparation();
            $itemPreparation->source_id = $modifier->id;
            $itemPreparation->source_type = get_class($modifier);
            $itemPreparation->is_done = false;
            $itemPreparation->save();
        }
    }

    /**
     * Handle the Modifier "deleted" event.
     *
     * @param  \App\Models\Modifier  $modifier
     * @return void
     */
    public function deleted(Modifier $modifier)
    {
        //
    }

    /**
     * Handle the Modifier "restored" event.
     *
     * @param  \App\Models\Modifier  $modifier
     * @return void
     */
    public function restored(Modifier $modifier)
    {
        //
    }

    /**
     * Handle the Modifier "force deleted" event.
     *
     * @param  \App\Models\Modifier  $modifier
     * @return void
     */
    public function forceDeleted(Modifier $modifier)
    {
        //
    }
}

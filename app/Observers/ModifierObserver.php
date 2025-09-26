<?php

namespace App\Observers;

use App\Models\ItemPreparation;
use App\Models\Modifier;
use App\Traits\ItemPreparationTrait;

class ModifierObserver
{
    use ItemPreparationTrait;

    /**
     * Handle the Modifier "updated" event.
     *
     * @param  \App\Models\Modifier  $modifier
     * @return void
     */
    public function updated(Modifier $modifier)
    {
    if (config('app.app_enabled') == 1) {
            $this->itemPreparation($modifier);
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
    if (config('app.app_enabled') == 1) {
            $this->itemPreparation($modifier);
        }
    }
}

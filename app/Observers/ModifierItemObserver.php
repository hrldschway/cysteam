<?php

namespace App\Observers;

use App\Models\ItemPreparation;
use App\Models\ModifierItem;
use App\Traits\ItemPreparationTrait;

class ModifierItemObserver
{
    use ItemPreparationTrait;

    /**
     * Handle the ModifierItem "created" event.
     *
     * @param  \App\Models\ModifierItem  $modifierItem
     * @return void
     */
    public function created(ModifierItem $modifierItem)
    {
    if (config('app.app_enabled') == 1) {
            $this->itemPreparation($modifierItem);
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
    if (config('app.app_enabled') == 1) {
            $this->itemPreparation($modifierItem);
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
    if (config('app.app_enabled') == 1) {
            $this->itemPreparation($modifierItem);
        }
    }
}

<?php

namespace App\Observers;

use App\Models\ItemIngredient;
use App\Models\ItemPreparation;
use App\Traits\ItemPreparationTrait;

class ItemIngredientObserver
{
    use ItemPreparationTrait;

    /**
     * Handle the ItemIngredient "created" event.
     *
     * @param  \App\Models\ItemIngredient  $itemIngredient
     * @return void
     */
    public function created(ItemIngredient $itemIngredient)
    {
        if (env('APP_ENABLED') == 1) {
            $this->itemPreparation($itemIngredient);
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
            $this->itemPreparation($itemIngredient);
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
        if (env('APP_ENABLED') == 1) {
            $this->itemPreparation($itemIngredient);
        }
    }
}

<?php

namespace App\Observers;

use App\Models\AppDiscount;
use App\Traits\FirestoreTrait;

class AppDiscountObserver
{
    use FirestoreTrait;

    /**
     * Handle the AppDiscount "created" event.
     *
     * @param  \App\Models\AppDiscount  $appDiscount
     * @return void
     */
    public function created(AppDiscount $appDiscount)
    {
        if (env('APP_ENABLED') == 1) {
            $this->updateAppDiscountInFirestore($appDiscount);
        }
    }

    /**
     * Handle the AppDiscount "updated" event.
     *
     * @param  \App\Models\AppDiscount  $appDiscount
     * @return void
     */
    public function updated(AppDiscount $appDiscount)
    {
        if (env('APP_ENABLED') == 1) {
            $this->updateAppDiscountInFirestore($appDiscount);
        }
    }

    /**
     * Handle the AppDiscount "deleted" event.
     *
     * @param  \App\Models\AppDiscount  $appDiscount
     * @return void
     */
    public function deleted(AppDiscount $appDiscount)
    {
        if (env('APP_ENABLED') == 1) {
            $this->deleteAppDiscountInFirestore($appDiscount);
        }
    }
}

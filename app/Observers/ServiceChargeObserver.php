<?php

namespace App\Observers;

use App\Models\ServiceCharge;
use App\Traits\FirestoreTrait;

class ServiceChargeObserver
{
    use FirestoreTrait;

    /**
     * Handle the ServiceCharge "created" event.
     *
     * @param  \App\Models\ServiceCharge  $serviceCharge
     * @return void
     */
    public function created(ServiceCharge $serviceCharge)
    {
        if (env('APP_ENABLED') == 1) {
            $this->updateServiceChargeInFirestore($serviceCharge);
        }
    }

    /**
     * Handle the ServiceCharge "updated" event.
     *
     * @param  \App\Models\ServiceCharge  $serviceCharge
     * @return void
     */
    public function updated(ServiceCharge $serviceCharge)
    {
        if (env('APP_ENABLED') == 1) {
            $this->updateServiceChargeInFirestore($serviceCharge);
        }
    }

    /**
     * Handle the ServiceCharge "deleted" event.
     *
     * @param  \App\Models\ServiceCharge  $serviceCharge
     * @return void
     */
    public function deleted(ServiceCharge $serviceCharge)
    {
        if (env('APP_ENABLED') == 1) {
            $this->deleteServiceChargeInFirestore($serviceCharge);
        }
    }
}

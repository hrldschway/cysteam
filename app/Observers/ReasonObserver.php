<?php

namespace App\Observers;

use App\Models\Reason;
use App\Traits\FirestoreTrait;

class ReasonObserver
{
    use FirestoreTrait;

    /**
     * Handle the Reason "created" event.
     *
     * @param  \App\Models\Reason  $reason
     * @return void
     */
    public function created(Reason $reason)
    {
    if (config('app.app_enabled') == 1) {
            $this->updateReasonInFirestore($reason);
        }
    }

    /**
     * Handle the Reason "updated" event.
     *
     * @param  \App\Models\Reason  $reason
     * @return void
     */
    public function updated(Reason $reason)
    {
    if (config('app.app_enabled') == 1) {
            $this->updateReasonInFirestore($reason);
        }
    }

    /**
     * Handle the Reason "deleted" event.
     *
     * @param  \App\Models\Reason  $reason
     * @return void
     */
    public function deleted(Reason $reason)
    {
    if (config('app.app_enabled') == 1) {
            $this->deleteReasonInFirestore($reason);
        }
    }
}

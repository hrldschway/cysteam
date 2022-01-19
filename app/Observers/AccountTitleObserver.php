<?php

namespace App\Observers;

use App\Models\AccountTitle;
use App\Traits\FirestoreTrait;

class AccountTitleObserver
{
    use FirestoreTrait;

    /**
     * Handle the AccountTitle "created" event.
     *
     * @param  \App\Models\AccountTitle  $accountTitle
     * @return void
     */
    public function created(AccountTitle $accountTitle)
    {
        if (env('APP_ENABLED') == 1) {
            $this->updateAccountTitleInFirestore($accountTitle);
        }
    }

    /**
     * Handle the AccountTitle "updated" event.
     *
     * @param  \App\Models\AccountTitle  $accountTitle
     * @return void
     */
    public function updated(AccountTitle $accountTitle)
    {
        if (env('APP_ENABLED') == 1) {
            $this->updateAccountTitleInFirestore($accountTitle);
        }
    }

    /**
     * Handle the AccountTitle "deleted" event.
     *
     * @param  \App\Models\AccountTitle  $accountTitle
     * @return void
     */
    public function deleted(AccountTitle $accountTitle)
    {
        if (env('APP_ENABLED') == 1) {
            $this->deleteAccountTitleInFirestore($accountTitle);
        }
    }
}

<?php

namespace App\Observers;

use App\Models\User;
use App\Traits\FirestoreTrait;

class UserObserver
{
    use FirestoreTrait;

    public function created(User $user)
    {
        if (env('APP_ENABLED') == 1) {
            $this->updateUserInFirestore($user);
        }
    }

    public function updated(User $user)
    {
        dump('updating');
        if (env('APP_ENABLED') == 1) {
            $this->updateUserInFirestore($user);
        }
    }

    public function deleted(User $user)
    {
        if (env('APP_ENABLED') == 1) {
            $this->deleteUserInFirestore($user);
        }
    }
}

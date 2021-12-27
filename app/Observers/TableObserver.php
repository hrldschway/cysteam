<?php

namespace App\Observers;

use App\Models\Table;
use App\Traits\FirestoreTrait;

class TableObserver
{
    use FirestoreTrait;

    /**
     * Handle the Table "created" event.
     *
     * @param  \App\Models\Table  $table
     * @return void
     */
    public function created(Table $table)
    {
        if (env('APP_ENABLED') == 1) {
            $this->updateTableListInFirestore($table);
        }
    }

    /**
     * Handle the Table "updated" event.
     *
     * @param  \App\Models\Table  $table
     * @return void
     */
    public function updated(Table $table)
    {
        if (env('APP_ENABLED') == 1) {
            $this->updateTableListInFirestore($table);
        }
    }

    /**
     * Handle the Table "deleted" event.
     *
     * @param  \App\Models\Table  $table
     * @return void
     */
    public function deleted(Table $table)
    {
        if (env('APP_ENABLED') == 1) {
            $this->deleteTableListInFirestore($table);
        }
    }
}

<?php

namespace App\Observers;

use App\Models\Task;
use App\Traits\FirestoreTrait;

class TaskObserver
{
    use FirestoreTrait;

    /**
     * Handle the Task "created" event.
     *
     * @param  \App\Models\Task  $task
     * @return void
     */
    public function created(Task $task)
    {
        if (env('APP_ENABLED') == 1) {
            $this->updateTaskInFirestore($task);
        }
    }

    /**
     * Handle the Task "updated" event.
     *
     * @param  \App\Models\Task  $task
     * @return void
     */
    public function updated(Task $task)
    {
        if (env('APP_ENABLED') == 1) {
            $this->updateTaskInFirestore($task);
        }
    }

    /**
     * Handle the Task "deleted" event.
     *
     * @param  \App\Models\Task  $task
     * @return void
     */
    public function deleted(Task $task)
    {
        if (env('APP_ENABLED') == 1) {
            $this->deleteTaskInFirestore($task);
        }
    }

}

<?php

namespace App\Observers;

use App\Models\TaskItem;
use App\Traits\FirestoreTrait;

class TaskItemObserver
{
    use FirestoreTrait;

    /**
     * Handle the TaskItem "created" event.
     *
     * @param  \App\Models\TaskItem  $taskItem
     * @return void
     */
    public function created(TaskItem $taskItem)
    {
        if (env('APP_ENABLED') == 1) {
            $this->updateTaskItemInFirestore($taskItem);
        }
    }

    /**
     * Handle the TaskItem "updated" event.
     *
     * @param  \App\Models\TaskItem  $taskItem
     * @return void
     */
    public function updated(TaskItem $taskItem)
    {
        if (env('APP_ENABLED') == 1) {
            $this->updateTaskItemInFirestore($taskItem);
        }
    }

    /**
     * Handle the TaskItem "deleted" event.
     *
     * @param  \App\Models\TaskItem  $taskItem
     * @return void
     */
    public function deleted(TaskItem $taskItem)
    {
        if (env('APP_ENABLED') == 1) {
            $this->deleteTaskItemInFirestore($taskItem);
        }
    }
}

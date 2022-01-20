<?php

namespace App\Observers;

use App\Models\Category;
use App\Models\ItemPreparation;
use App\Traits\FirestoreTrait;

class CategoryObserver
{
    use FirestoreTrait;

    /**
     * Handle the Category "created" event.
     *
     * @param  \App\Models\Category  $category
     * @return void
     */
    public function created(Category $category)
    {
        //
    }

    /**
     * Handle the Category "updated" event.
     *
     * @param  \App\Models\Category  $category
     * @return void
     */
    public function updated(Category $category)
    {
        if (env('APP_ENABLED') == 1) {
            foreach ($category->items as $item) {
                $this->updateItemInFirestore($item);
            }

            $itemPreparation = new ItemPreparation();
            $itemPreparation->source_id = $category->id;
            $itemPreparation->source_type = get_class($category);
            $itemPreparation->is_done = false;
            $itemPreparation->save();
        }
    }

    /**
     * Handle the Category "deleted" event.
     *
     * @param  \App\Models\Category  $category
     * @return void
     */
    public function deleted(Category $category)
    {
        //
    }

    /**
     * Handle the Category "restored" event.
     *
     * @param  \App\Models\Category  $category
     * @return void
     */
    public function restored(Category $category)
    {
        //
    }

    /**
     * Handle the Category "force deleted" event.
     *
     * @param  \App\Models\Category  $category
     * @return void
     */
    public function forceDeleted(Category $category)
    {
        //
    }
}

<?php

namespace App\Observers;

use App\Models\Category;
use App\Traits\FirestoreTrait;
use App\Traits\ItemPreparationTrait;

class CategoryObserver
{
    use FirestoreTrait, ItemPreparationTrait;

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

            $this->updateCategoryInFirestore($category);
            $this->itemPreparation($category);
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
        if (env('APP_ENABLED') == 1) {
            $this->deleteCategoryInFirestore($category);
            $this->itemPreparation($category);
        }
    }
}

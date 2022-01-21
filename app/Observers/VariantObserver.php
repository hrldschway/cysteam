<?php declare(strict_types = 1);

namespace App\Observers;

use App\Models\Variant;
use App\Traits\FirestoreTrait;
use App\Traits\ItemPreparationTrait;
use Illuminate\Support\Facades\Log;

class VariantObserver
{
    use FirestoreTrait, ItemPreparationTrait;

    public function updated(Variant $variant)
    {
        if (env('APP_ENABLED') == 1) {
			foreach ($variant->itemVariants as $itemVariant) {
				// Todo: event job
				// $this->updateItemInFirestore($itemVariant->item);
			}

            $this->itemPreparation($variant);
        }
    }

    public function created(Variant $variant)
    {
        if (env('APP_ENABLED') == 1) {
            foreach ($variant->itemVariants as $itemVariant) {
				// Todo: event job
				// $this->updateItemInFirestore($itemVariant->item);
			}
        }
    }

    /**
     * Handle the Variant "deleted" event.
     *
     * @param Variant $variant
     * @return void
     */
    public function deleted(Variant $variant)
    {
        if (env('APP_ENABLED') == 1) {
            $this->itemPreparation($variant);
        }
    }
}

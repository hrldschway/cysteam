<?php declare(strict_types = 1);

namespace App\Observers;

use App\Models\Item;
use App\Models\ItemPreparation;
use App\Models\Variant;
use App\Traits\FirestoreTrait;
use Illuminate\Support\Facades\Log;

class VariantObserver
{
    use FirestoreTrait;

    public function updated(Variant $variant)
    {
        if (env('APP_ENABLED') == 1) {
			foreach ($variant->itemVariants as $itemVariant) {
				// Todo: event job
				// $this->updateItemInFirestore($itemVariant->item);
			}

            $itemPreparation = new ItemPreparation();
            $itemPreparation->source_id = $variant->id;
            $itemPreparation->source_type = get_class($variant);
            $itemPreparation->is_done = false;
            $itemPreparation->save();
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
}

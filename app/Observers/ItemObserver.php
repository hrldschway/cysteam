<?php declare(strict_types = 1);

namespace App\Observers;

use Illuminate\Database\Eloquent\Builder;
use App\Models\Item;
use Illuminate\Support\Facades\Log;
use Kreait\Firebase\Firestore;
use Throwable;
use App\Traits\FirestoreTrait;

class ItemObserver
{
	use FirestoreTrait;

    public function updated(Item $item)
    {
		if (env('APP_ENABLED') == 1) {
			$this->updateItemInFirestore($item);
		}
    }

	public function created(Item $item)
    {
		if (env('APP_ENABLED') == 1) {
			$this->updateItemInFirestore($item);
		}
    }
}

<?php

namespace App\Observers;

use App\Enums\PurchaseRequestState;
use App\Models\PurchaseRequestItem;

class PurchaseRequestItemObserver
{
    /**
     * Handle the PurchaseRequestItem "updated" event.
     *
     * @param  \App\Models\PurchaseRequestItem  $purchaseRequestItem
     * @return void
     */
    public function updated(PurchaseRequestItem $purchaseRequestItem)
    {
        if($purchaseRequestItem->purchaseRequest) {
            $purchaseRequest = $purchaseRequestItem->purchaseRequest;
            $purchaseRequest->state = PurchaseRequestState::IN_PROGRESS;
            $purchaseRequest->save();
        }
    }

    /**
     * Handle the PurchaseRequestItem "deleted" event.
     *
     * @param  \App\Models\PurchaseRequestItem  $purchaseRequestItem
     * @return void
     */
    public function deleted(PurchaseRequestItem $purchaseRequestItem)
    {
        if($purchaseRequestItem->purchaseRequest) {
            $purchaseRequest = $purchaseRequestItem->purchaseRequest;
            $purchaseRequest->state = PurchaseRequestState::IN_PROGRESS;
            $purchaseRequest->save();
        }
    }

    /**
     * Handle the PurchaseRequestItem "force deleted" event.
     *
     * @param  \App\Models\PurchaseRequestItem  $purchaseRequestItem
     * @return void
     */
    public function forceDeleted(PurchaseRequestItem $purchaseRequestItem)
    {
        if($purchaseRequestItem->purchaseRequest) {
            $purchaseRequest = $purchaseRequestItem->purchaseRequest;
            $purchaseRequest->state = PurchaseRequestState::IN_PROGRESS;
            $purchaseRequest->save();
        }
    }
}

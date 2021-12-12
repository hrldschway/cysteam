<?php

namespace App\Observers;

use App\Models\History;
use App\Models\ReceiptEntryInventory;

class ReceiptEntryInventoryObserver
{
    /**
     * Handle the ReceiptEntryInventory "created" event.
     *
     * @param  \App\Models\ReceiptEntryInventory  $receiptEntryInventory
     * @return void
     */
    public function created(ReceiptEntryInventory $receiptEntryInventory)
    {
        $history = new History();
        $history->user_id = auth()->user()->id;
        $history->source_type = ReceiptEntryInventory::class;
        $history->source_id = $receiptEntryInventory->id;
        $history->description = $receiptEntryInventory->item->name . ' was saved to draft list with the quantity of '
            . $receiptEntryInventory->quantity . ' before saving to inventory.';
        $history->save();
    }

    /**
     * Handle the ReceiptEntryInventory "updated" event.
     *
     * @param  \App\Models\ReceiptEntryInventory  $receiptEntryInventory
     * @return void
     */
    public function updated(ReceiptEntryInventory $receiptEntryInventory)
    {
        //
    }

    /**
     * Handle the ReceiptEntryInventory "deleted" event.
     *
     * @param  \App\Models\ReceiptEntryInventory  $receiptEntryInventory
     * @return void
     */
    public function deleted(ReceiptEntryInventory $receiptEntryInventory)
    {
        //
    }

    /**
     * Handle the ReceiptEntryInventory "restored" event.
     *
     * @param  \App\Models\ReceiptEntryInventory  $receiptEntryInventory
     * @return void
     */
    public function restored(ReceiptEntryInventory $receiptEntryInventory)
    {
        //
    }

    /**
     * Handle the ReceiptEntryInventory "force deleted" event.
     *
     * @param  \App\Models\ReceiptEntryInventory  $receiptEntryInventory
     * @return void
     */
    public function forceDeleted(ReceiptEntryInventory $receiptEntryInventory)
    {
        //
    }
}

<?php

namespace App\Listeners\Items;

use App\Enums\ItemHistoryType;
use App\Events\Items\ItemHistoryWasGenerated;
use App\Models\Inventory;
use App\Models\SupplierItem;
use App\Traits\ItemHistoryTrait;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Arr;

class GenerateItemHistory implements ShouldQueue
{
    use ItemHistoryTrait;

    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
    }

    /**
     * Handle the event.
     *
     * @param  object  $event
     * @return void
     */
    public function handle(ItemHistoryWasGenerated $event)
    {
        switch ($event->itemHistoryType) {
            case ItemHistoryType::PRICE():
                $this->generateItemPriceHistory($event->modelId, $event->previousValue, $event->updatedValue, $event->userId);
                break;
            case ItemHistoryType::COST():
                $inventory = Inventory::find($event->modelId);
                $latestInventory = Inventory::latest()->first();
                if (object_get($latestInventory, 'id', null) == $inventory->id) {
                    $this->generateItemPurchasePriceHistory($inventory, $event->previousValue, $event->updatedValue, $event->userId);
                } elseif ($event->previousValue != $event->updatedValue) {
                    $previousPurchasePrice = Arr::get($latestInventory, 'purchase_price', 0);
                    if ($previousPurchasePrice && $previousPurchasePrice != $event->updatedValue) {
                        $this->generateItemPurchasePriceHistory($inventory, $previousPurchasePrice, $event->updatedValue, $event->userId);
                    }
                }
                break;
            case ItemHistoryType::SUPPLIER():
                $this->generateItemSupplierPriceHistory($event->modelId, $event->previousValue, $event->updatedValue, $event->userId);
                break;
            case ItemHistoryType::NAME():
                $this->generateItemNameHistory($event->modelId, $event->previousValue, $event->updatedValue, $event->userId);
                break;
        }
    }
}

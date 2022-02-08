<?php

namespace App\Traits;

use Akaunting\Money\Money;
use App\Enums\ItemHistoryType;
use App\Models\Inventory;
use App\Models\Item;
use App\Models\ItemHistory;

trait ItemHistoryTrait
{
    private function getDescription(Item $item, ItemHistoryType $itemHistoryType, $inventoryId = null, $isNew = false)
    {
        $inventory = Inventory::find($inventoryId);
        switch ($itemHistoryType->value) {
            case ItemHistoryType::COST:
                if ($inventory) {
                    dump('original inventory: ', $inventory->getOriginal());
                    dump('updated inventory: ', $inventory->getDirty());
                }
                break;
            case ItemHistoryType::PRICE:
                $description = 'The selling price is set to ' . money(object_get($item, 'price_with_tax', 0), 'PHP') . '.';
                if ($isNew) {
                    $description = 'Created a new item with price ' . money(object_get($item, 'price_with_tax', 0), 'PHP') . '.';
                }
                break;
        }
        return $description;
    }

    public function generateItemHistory(Item $item, ItemHistoryType $itemHistoryType, $inventoryId = null, $isNew = false)
    {
        $inventory = Inventory::find($inventoryId);
        $itemHistory = new ItemHistory();
        $itemHistory->item_id = $item->id;
        $itemHistory->inventory_id = object_get($inventory, 'id', null);
        $itemHistory->type = $itemHistoryType;
        $itemHistory->description = $this->getDescription($item, $itemHistoryType, $inventoryId, $isNew);
        $itemHistory->save();
    }
}

<?php

namespace App\Traits;

use App\Enums\GeneralInventoryType;
use App\Enums\ItemHistoryType;
use App\Events\Items\ItemHistoryWasGenerated;
use App\Models\History;
use App\Models\Inventory;

trait InventoryTrait
{
    use GeneralInventorable;

    public function storeInventory($inventory)
    {
        try {
            $this->generateGeneralInventory($inventory, GeneralInventoryType::DEBIT());
            event(new ItemHistoryWasGenerated(ItemHistoryType::COST(), $inventory->id, 0, $inventory->purchase_price, auth()->user()->id));
        } catch (\Throwable $th) {
            throw ($th);
            return $th;
        }
    }

    public function updateInventory($inventory, $previousPrice)
    {
        event(new ItemHistoryWasGenerated(ItemHistoryType::COST(), $inventory->id, $previousPrice, $inventory->purchase_price, auth()->user()->id));

        if ($previousPrice != $inventory->purchase_price) {
            $history = new History();
            $history->user_id = auth()->user()->id;
            $history->source_type = Inventory::class;
            $history->source_id = $inventory->id;
            $history->description = object_get($inventory->item, 'name_with_brand', null)
                . ' with Inventory #' . $inventory->id . ' cost was updated to '
                . money(object_get($inventory, 'purchase_price', 0), 'PHP') . ' from '
                . money($previousPrice, 'PHP') . '.';
            $history->save();
        }
    }
}

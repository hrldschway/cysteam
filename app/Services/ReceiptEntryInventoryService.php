<?php

namespace App\Services;

use App\Enums\GeneralInventoryType;
use App\Enums\ItemHistoryType;
use App\Enums\PurchaseOrderItemState;
use App\Events\Items\ItemHistoryWasGenerated;
use App\Models\Inventory;
use App\Models\ReceiptEntry;
use App\Traits\GeneralInventorable;
use App\Traits\HistoryTrait;
use Illuminate\Support\Facades\DB;

class ReceiptEntryInventoryService
{
    use GeneralInventorable, HistoryTrait;

    public function saveReceiptEntryInventoryToInventories(ReceiptEntry $receiptEntry, float $sellingPrice, bool $isLate = false)
    {
        try {
            DB::beginTransaction();
            foreach ($receiptEntryInventories = $receiptEntry->receiptEntryInventories()
                ->whereNull('batch')->where('has_inventory', false)
                ->get() as $receiptEntryInventory) {
                $this->generateGeneralInventory($receiptEntryInventory, GeneralInventoryType::DEBIT(), $receiptEntryInventory->quantity);

                $inventory = new Inventory($receiptEntryInventory->getOriginal());
                $inventory->source_type = PurchaseOrderItem::class;
                $inventory->source_id = $receiptEntryInventory->purchase_order_item_id;
                $inventory->original_quantity = $receiptEntryInventory->quantity;
                $inventory->save();

                if ($isLate) {
                    $receiptEntry->received_quantity += $inventory->original_quantity;
                    $receiptEntry->save();

                    $purchaseOrderItem = $receiptEntry->purchaseOrderItem;
                    $purchaseOrderItem->quantity = $receiptEntry->received_quantity;
                    $purchaseOrderItem->save();
                }

                event(new ItemHistoryWasGenerated(ItemHistoryType::COST(), $inventory->id, 0, $inventory->purchase_price, auth()->user()->id));
                $this->generateHistory($inventory);

                $purchaseOrderItem = $receiptEntry->purchaseOrderItem;
                $purchaseOrderItem->state = PurchaseOrderItemState::COMPLETED;
                $purchaseOrderItem->save();

                $receiptEntryInventory->has_inventory = true;
                $receiptEntryInventory->save();

                if ($receiptEntry->item()->exists() && floatval($sellingPrice)) {
                    $item = $receiptEntry->item;
                    $item->price = $sellingPrice;
                    $item->save();
                }
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            throw ($th);
        }
    }
}

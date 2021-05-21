<?php

namespace App\Console\Commands;

use App\Models\CartItem;
use App\Models\Item;
use App\Models\EndingInventory;
use App\Models\GeneralInventory;
use App\Models\Inventory;
use App\Models\InventoryAdjustment;
use App\Models\InventoryCountDiscrepancy;
use App\Models\ItemEndingInventory;
use App\Models\ReceiptEntry;
use App\Models\Refund;
use App\Models\TruckingItem;
use Carbon\Carbon;
use Illuminate\Console\Command;

class GeneralInventoryCleanUp extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'inventory:general-inventories-clean-up';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clean General Inventories before generating ending inventory';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $generalInventories = GeneralInventory::all();

        foreach($generalInventories as $source) {
            switch ($source->source_type) {
                case Item::class:
                    $isExist = Item::find($source->source_id);
                    if (!$isExist) {
                        dump($source);
                        $source->delete();
                    }
                break;
                case Inventory::class:
                    $isExist = Inventory::find($source->source_id);
                    if (!$isExist) {
                        dump($source);
                        $source->delete();
                    }
                break;
                    
                case ReceiptEntry::class:
                    $isExist = ReceiptEntry::find($source->source_id);
                    if (!$isExist) {
                        dump($source);
                        $source->delete();
                    }
                break;
                    
                case Refund::class:
                    $isExist = Refund::find($source->source_id);
                    if (!$isExist) {
                        dump($source);
                        $source->delete();
                    }
                break;

                case CartItem::class:
                    $isExist = CartItem::find($source->source_id);
                    if (!$isExist) {
                        dump($source);
                        $source->delete();
                    }
                break;
                        
                case InventoryAdjustment::class:
                    $isExist = InventoryAdjustment::find($source->source_id);
                    if (!$isExist) {
                        dump($source);
                        $source->delete();
                    }
                break;

                case InventoryCountDiscrepancy::class:
                    $isExist = InventoryCountDiscrepancy::find($source->source_id);
                    if (!$isExist) {
                        dump($source);
                        $source->delete();
                    }
                break;

                case TruckingItem::class:
                    $isExist = TruckingItem::find($source->source_id);
                    if (!$isExist) {
                        dump($source);
                        $source->delete();
                    }
                break;
            }
        }

        return 0;
    }
}

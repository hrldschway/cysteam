<?php

namespace App\Console\Commands;


use App\Models\CartItem;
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

class GenerateItemEndingInventory extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'item-ending-inventories:generate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate item ending inventory.';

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
        $lastEndingInventory = EndingInventory::where('is_completed', 1)->orderByDesc('requested_at')->first();
        $firstPendingEndingInventory = EndingInventory::where('is_completed', 0)->orderBy('requested_at')->first();
        
        if($lastEndingInventory && $firstPendingEndingInventory) {
            $generalInventories = GeneralInventory::whereDate('date', '>', $lastEndingInventory->requested_at)
                ->get()->groupBy('item_id');
            $this->generateItemEndingInventory($firstPendingEndingInventory, $generalInventories);
        } elseif($firstPendingEndingInventory) {
            $generalInventories = GeneralInventory::whereDate('date', '<=', $firstPendingEndingInventory->requested_at)
            ->get()->groupBy('item_id');
            $this->generateItemEndingInventory($firstPendingEndingInventory, $generalInventories);
        } else {
            $this->info('No pending ending inventory available.');
        }
    }

    protected function generateItemEndingInventory($firstPendingEndingInventory, $generalInventories) {
        $lastEndingInventory = EndingInventory::where('is_completed', 1)->orderByDesc('requested_at')->first();

        foreach($generalInventories as $itemId => $generalInventory) {
            $beginningInventory = 0;
            $purchase = 0;
            $salesReturn = 0;
            $itemsSold = 0;
            $inventoryAdjustment = 0;
            $costPerUnit = 0;
            $costOfSales = 0;
            $costEndingInventory = 0;
            $soldItemsCount = $generalInventory->sum('credit');

            foreach($generalInventory as $source) {
                switch ($source->source_type) {
                    case Inventory::class:
                        $beginningInventory += $source->debit;
                        $costPerUnit += $source->source->purchase_price;
                        
                        if($soldItemsCount > $source->debit) {
                            $soldItemsCount -= $source->debit;
                            $costOfSales += ($source->debit * $source->source->purchase_price);
                        } elseif(($soldItemsCount < $source->debit) && ($soldItemsCount > 0)) {
                            $costOfSales += ($soldItemsCount * $source->source->purchase_price);
                            $costEndingInventory += (($source->debit - $soldItemsCount) * $source->source->purchase_price);
                            $soldItemsCount = 0;
                        } else {
                            $costEndingInventory += ($source->debit * $source->source->purchase_price);
                        }
                    break;
                        
                    case ReceiptEntry::class:
                        $purchase += $source->debit;
                        $costPerUnit += $source->source->cost_per_unit;
                        
                        if($soldItemsCount > $source->debit) {
                            $soldItemsCount -= $source->debit;
                            $costOfSales += ($source->debit * $source->source->cost_per_unit);
                        } elseif(($soldItemsCount < $source->debit) && ($soldItemsCount > 0)) {
                            $costOfSales += ($soldItemsCount * $source->source->cost_per_unit);
                            $remaining = $source->debit - $soldItemsCount;
                            $costEndingInventory += (($source->debit - $soldItemsCount) * $source->source->cost_per_unit);
                            $soldItemsCount = 0;
                        } else {
                            $costEndingInventory += ($source->debit * $source->source->cost_per_unit);
                        }
                    break;
                        
                    case Refund::class:
                        $salesReturn += $source->debit;
                        $costPerUnit += $source->source->cartItem->inventories()->first()->purchase_price;
                        
                        if($soldItemsCount > $source->debit) {
                            $soldItemsCount -= $source->debit;
                            $costOfSales += ($source->debit * $source->source->cartItem->inventories()->first()->purchase_price);
                        } elseif(($soldItemsCount < $source->debit) && ($soldItemsCount > 0)) {
                            $costOfSales += ($soldItemsCount * $source->source->cartItem->inventories()->first()->purchase_price);
                            $remaining = $source->debit - $soldItemsCount;
                            $costEndingInventory += (($source->debit - $soldItemsCount) * $source->source->cartItem->inventories()->first()->purchase_price);
                            $soldItemsCount = 0;
                        } else {
                            $costEndingInventory += ($source->debit * $source->source->cartItem->inventories()->first()->purchase_price);
                        }
                    break;

                    case CartItem::class:
                        if(!empty($source->debit)) {
                            $salesReturn += $source->debit;
                            $costPerUnit += $source->source->cost;
                            
                            if($soldItemsCount > $source->debit) {
                                $soldItemsCount -= $source->debit;
                                $costOfSales += ($source->debit * $source->source->cost);
                            } elseif(($soldItemsCount < $source->debit) && ($soldItemsCount > 0)) {
                                $costOfSales += ($soldItemsCount * $source->source->cost);
                                $remaining = $source->debit - $soldItemsCount;
                                $costEndingInventory += (($source->debit - $soldItemsCount) * $source->source->cost);
                                $soldItemsCount = 0;
                            } else {
                                $costEndingInventory += ($source->debit * $source->source->cost);
                            }
                        } elseif($source->credit) {
                            $itemsSold += $source->credit;
                        }
                    break;
                            
                    case InventoryAdjustment::class:
                        $inventoryAdjustment += $source->credit;
                    break;

                    case InventoryCountDiscrepancy::class:
                        $inventoryAdjustment += $source->credit;
                    break;

                    case TruckingItem::class:
                        if(!empty($source->debit)) {
                            $costPerUnit += $source->source->price;
                            $salesReturn += $source->debit;

                            if($soldItemsCount > $source->debit) {
                                $soldItemsCount -= $source->debit;
                                $costOfSales += ($source->debit * $source->source->price);
                            } elseif(($soldItemsCount < $source->debit) && ($soldItemsCount > 0)) {
                                $costOfSales += ($soldItemsCount * $source->source->price);
                                $remaining = $source->debit - $soldItemsCount;
                                $costEndingInventory += (($source->debit - $soldItemsCount) * $source->source->price);
                                $soldItemsCount = 0;
                            } else {
                                $costEndingInventory += ($source->debit * $source->source->price);
                            }
                        } elseif(!empty($source->credit)) {
                            $itemsSold += $source->credit;
                        }
                    break;
                }

                if($soldItemsCount === 0) {
                    continue;
                }
            }

            $totalEndingInventory = ($beginningInventory + $purchase + $salesReturn) 
                - ($itemsSold + $inventoryAdjustment);

            $itemEndingInventory = new ItemEndingInventory();
            $itemEndingInventory->item_id = $itemId;
            $itemEndingInventory->ending_inventory_id = $firstPendingEndingInventory->id;
            $itemEndingInventory->beginning_inventory = $beginningInventory;
            $itemEndingInventory->purchase = $purchase;
            $itemEndingInventory->sales_return = $salesReturn;
            $itemEndingInventory->item_sold = $itemsSold;
            $itemEndingInventory->inventory_adjustment = $inventoryAdjustment;
            $itemEndingInventory->ending_inventory = $totalEndingInventory;
            $itemEndingInventory->cost_per_unit = $costPerUnit;
            $itemEndingInventory->cost_of_sales = $costOfSales;
            $itemEndingInventory->cost_ending_inventory = $costEndingInventory;
            $itemEndingInventory->save();
        }
        
        $firstPendingEndingInventory->is_completed = true;
        $firstPendingEndingInventory->save();

        $this->info('The item ending inventories from ' . ($lastEndingInventory 
            ? Carbon::parse($lastEndingInventory->requested_at)->format('F j, Y') : 'the beginning') . ' to ' 
            . Carbon::parse($firstPendingEndingInventory->requested_at)->format('F j, Y') . ' was created successfully.');
    }
}

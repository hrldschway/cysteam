<?php

namespace App\Console\Commands;

use App\Models\Category;
use App\Models\Item;
use App\Models\ItemIngredient;
use App\Models\ItemPreparation;
use App\Models\ItemVariant;
use App\Models\Modifier;
use App\Models\ModifierItem;
use App\Models\Supplier;
use App\Models\SupplierItem;
use App\Models\ToSyncItem;
use App\Models\Variant;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class PreparationOfItems extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'prepare:items';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Prepare items and related models to be synced to Firestore.';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    private function prepareItems($itemPreparations)
    {
        try {
            DB::beginTransaction();
                foreach ($itemPreparations as $itemPreparation) {
                    $sourceId = $itemPreparation->source_id;
        
                    switch ($itemPreparation->source_type) {
                        case Category::class:
                            $category = Category::find($sourceId);
        
                            if ($category && $category->items->isNotEmpty()) {
                                foreach ($category->items as $item) {
                                    $toSyncItem = new ToSyncItem();
                                    $toSyncItem->item_id = $item->id;
                                    $toSyncItem->save();
                                }
                            }
                            
                            break;

                        case Item::class:
                            $item = Item::find($sourceId);
        
                            if ($item) {
                                $toSyncItem = new ToSyncItem();
                                $toSyncItem->item_id = $item->id;
                                $toSyncItem->save();
                            }
        
                            break;

                        case ItemIngredient::class:
                            $itemIngredient = ItemIngredient::find($sourceId);
        
                            if ($itemIngredient && $itemIngredient->itemVariant) {
                                $toSyncItem = new ToSyncItem();
                                $toSyncItem->item_id = $itemIngredient->itemVariant->item->id;
                                $toSyncItem->save();
                            }
                            
                            break;

                        case ItemVariant::class:
                            $itemVariant = ItemVariant::find($sourceId);
                            
                            if ($itemVariant) {
                                $toSyncItem = new ToSyncItem();
                                $toSyncItem->item_id = $itemVariant->item->id;
                                $toSyncItem->save();
                            }
                            
                            break;
        
                        case Modifier::class:
                            $modifier = Modifier::find($sourceId);
        
                            if ($modifier && $modifier->items->isNotEmpty()) {
                                foreach ($modifier->items as $item) {
                                    $toSyncItem = new ToSyncItem();
                                    $toSyncItem->item_id = $item->id;
                                    $toSyncItem->save();
                                }
                            }
                            
                            break;
        
                        case ModifierItem::class:
                            $modifierItem = ModifierItem::find($sourceId);
                            $modifier = $modifierItem->modifier;
        
                            if ($modifier && $modifier->items->isNotEmpty()) {
                                foreach ($modifier->items as $item) {
                                    $toSyncItem = new ToSyncItem();
                                    $toSyncItem->item_id = $item->id;
                                    $toSyncItem->save();
                                }
                            }
                            
                            break;
        
                        case Supplier::class:
                            $supplier = Supplier::find($sourceId);
        
                            if ($supplier && $supplier->supplierItems->isNotEmpty()) {
                                foreach ($supplier->supplierItems as $supplierItem) {
                                    $toSyncItem = new ToSyncItem();
                                    $toSyncItem->item_id = $supplierItem->item->id;
                                    $toSyncItem->save();
                                }
                            }
                            
                            break;

                        case SupplierItem::class:
                            $supplierItem = SupplierItem::find($sourceId);
                            
                            if ($supplierItem) {
                                $toSyncItem = new ToSyncItem();
                                $toSyncItem->item_id = $supplierItem->item->id;
                                $toSyncItem->save();
                            }
                            
                            break;

                        case Variant::class:
                            $variant = Variant::find($sourceId);
                            
                            if ($variant && $variant->itemVariants->isNotEmpty()) {
                                foreach ($variant->itemVariants as $itemVariant) {
                                    $toSyncItem = new ToSyncItem();
                                    $toSyncItem->item_id = $itemVariant->item->id;
                                    $toSyncItem->save();
                                }
                            }
        
                            break;
                    }
                    
                    $itemPreparation->is_done = true;
                    $itemPreparation->save();
                }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }
    }
    
    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $itemPreparations = ItemPreparation::where('is_done', false)->get();
        
        if(!count($itemPreparations)) {
            return $this->info('No items needed to be prepared to sync to firestore.');
        }
        
        $this->prepareItems($itemPreparations);
        $this->newLine();
        $this->info('Finished checking items needed to be prepared to sync to firestore.');
    }
}

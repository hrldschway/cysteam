<?php

namespace App\Console\Commands;

use App\Models\Item;
use App\Models\ItemPreparation;
use App\Models\ItemVariant;
use App\Models\ToSyncItem;
use App\Models\Variant;
use Illuminate\Console\Command;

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

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $itemPreparations = ItemPreparation::where('is_done', false)->get()->take(3);
        // dd($itemPreparations);

        foreach ($itemPreparations as $itemPreparation) {
            // $a = resolve($itemPreparation->source_type);
            // dd($a::find($itemPreparation->source_id));

            $sourceId = $itemPreparation->source_id;

            switch ($itemPreparation->source_type) {
                case Item::class:
                    $itemId = $sourceId;

                    $toSyncItem = new ToSyncItem();
                    $toSyncItem->item_id = $itemId;
                    $toSyncItem->save();

                    break;
                
                case Variant::class:
                    $variant = Variant::find($sourceId);
                    
                    foreach ($variant->itemVariants as $itemVariant) {
                        $toSyncItem = new ToSyncItem();
                        $toSyncItem->item_id = $itemVariant->item->id;
                        $toSyncItem->save();
                    }

                case ItemVariant::class:
                    $itemVariant = ItemVariant::find($sourceId);
                    //

                default:
                    # code...
                    break;
            }
            
            $itemPreparation->is_done = true;
            $itemPreparation->save();
        }
    }
}

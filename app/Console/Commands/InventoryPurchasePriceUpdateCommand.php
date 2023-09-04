<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

// Todo: to remove
class InventoryPurchasePriceUpdateCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'inventory:update-purchase-price';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update inventories with zero purchase price based on the most recent cost in item_histories';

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
        // Fetch all inventories with zero purchase_price
        $inventories = DB::table('inventories')
            ->where('purchase_price', 0)
			->whereNull('deleted_at')
            ->get();

        foreach ($inventories as $inventory) {
            // Find the most recent cost for each item from item_histories
            $mostRecentCost = DB::table('item_histories')
                ->where('item_id', $inventory->item_id)
                ->where('type', 'cost')
                ->orderByDesc('created_at')  // assuming you have a timestamp
                ->first();

            if ($mostRecentCost) {
                // Update the inventories with the most recent cost
                DB::table('inventories')
                    ->where('id', $inventory->id)
                    ->update(['purchase_price' => $mostRecentCost->amount]);
            }
        }

        $this->info('Successfully updated inventory purchase price.');
        return 0;
    }
}

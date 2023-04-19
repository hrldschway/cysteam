<?php

namespace App\Console\Commands;

use App\Enums\InventoryState;
use App\Models\ExpiredInventory;
use App\Models\Lot;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

class InventoryExpiration extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'inventory:expiration';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Remove expired product from inventory';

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
        // $lots = Lot::whereHas('inventories')->get();
        
        // foreach ($lots as $lot) {
        //     if (Carbon::parse($lot->expiration_date) >= Carbon::today()) {
        //         foreach ($lot->inventories as $inventory) {
        //             if (Carbon::parse($lot->expiration_date)->diffInMonths(Carbon::today()) <= $inventory->item->duration_before_expiration && $inventory->state != InventoryState::EXPIRED) {
        //                 $expiredInventory = new ExpiredInventory($inventory->getOriginal());
        //                 $expiredInventory->state = InventoryState::EXPIRED;
        //                 $expiredInventory->lot_number = $lot->lot_number;
        //                 $expiredInventory->expiration_date = $lot->expiration_date;
        //                 $expiredInventory->save();
    
        //                 $inventory->quantity = 0;
        //                 $inventory->state = InventoryState::EXPIRED;
        //                 $inventory->save();
    
        //                 $lot->delete();
        //             }
        //         }
        //     }
        // }
    }
}

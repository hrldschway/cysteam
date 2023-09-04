<?php

namespace App\Console\Commands;

use App\Models\CartItems;
use App\Models\ItemHisoty;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

// Todo: to remove
class CartItemCostFixerCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cart-item:update-cost';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update cart items with zero cost based on the most recent cost in item_histories';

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
        // Fetch all cart_items with zero cost
        $cartItems = DB::table('cart_items')
            ->where('cost', 0)
            ->get();

        foreach ($cartItems as $cartItem) {
            // Find the most recent cost for each item from item_histories
            $mostRecentCost = DB::table('item_histories')
                ->where('item_id', $cartItem->item_id)
                ->where('type', 'cost')
                ->orderByDesc('created_at')  // assuming you have a timestamp
                ->first();

            if ($mostRecentCost) {
                // Update the cart_items with the most recent cost
                DB::table('cart_items')
                    ->where('id', $cartItem->id)
                    ->update(['cost' => $mostRecentCost->amount]);
            }
        }

        $this->info('Successfully updated cart items cost.');
        return 0;
    }
}

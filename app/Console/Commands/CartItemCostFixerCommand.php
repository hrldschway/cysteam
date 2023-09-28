<?php

namespace App\Console\Commands;

use App\Models\CartItem;
use App\Services\CartItemService;
use App\Traits\CartItemUpdateCostTrait;
use Illuminate\Console\Command;

// Todo: to remove
class CartItemCostFixerCommand extends Command
{
    use CartItemUpdateCostTrait;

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
    public function handle(CartItemService $cartItemService)
    {
        $this->info('Fetching cart items with zero cost.');
        if ($cartItems = CartItem::where(function ($query) {
            $query->where('cost', 0)
                ->orWhere('cost_of_sales', 0);
        })->get()) {
            $progressBar = $this->output->createProgressBar($cartItems->count());
            foreach ($cartItems as $cartItem) {
                $cartItemService->updateCartItemCost($cartItem);
                $progressBar->advance();
            }
            $progressBar->finish();
            $this->newLine();
            return $this->info('Successfully updated cart items cost.');
        }
        $this->newLine();
        return $this->info('No cart item with zero cost found.');
    }
}

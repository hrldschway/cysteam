<?php

namespace App\Console\Commands;

use App\Models\Cart;
use App\Models\CartItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Console\Command;
use Throwable;

class GeneratePricingsToCarts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'generate:cart-pricing';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = "Generate pricings for carts that don't have pricings for cart item adjustments.";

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
        $carts = Cart::where('discount', '>', 0)->where('sales_discount', 0)->get();

        $cartItems = CartItem::where('discount', '>', 0)
            ->where('item_discount', 0)
            ->get();

        $cartsCount = count($carts);

        $cartItemsCount = count($cartItems);

        if(!$cartsCount && !$cartItemsCount) {
            $this->info("Congrats, you don't have any work left to do here.");
            return;
        }

        if ($this->confirm('Pricing will be generated for ' . $cartsCount . ' carts and ' 
            . $cartItemsCount . ' cart items ' .  '.' . PHP_EOL . 'Do you wish to continue?')) {
            
            if($cartsCount) {
                $this->info('Generating pricing for carts.');
                try {
                    DB::beginTransaction();
                    $this->withProgressBar($carts, function($cart) {
                        $cart->sales_discount = round(($cart->discount / $cart->gross_amount_with_item_discount)
                            * 100, 2);
                        $cart->is_sales_discount_percentage = true;
                        $cart->save();
                    });
                    DB::commit();
                    $this->newLine();
                    $this->info('The pricing has been generated for ' . $cartsCount . ' carts.');
                } catch(\Throwable $th) {
                    DB::rollBack();
                    $this->error('Something went wrong, undoing changes.');
                }
            } else {
                $this->info('No cart needed to generate pricing. Proceeding to cart items.');
            }
            $this->newLine();

            if($cartItemsCount) {
                $this->info('Generating pricing for cart items.');
                try {
                    DB::beginTransaction();
                    $this->withProgressBar($cartItems, function($cartItem) {
                        $cartItem->item_discount = round(($cartItem->discount / $cartItem->gross_amount) * 100, 2);
                        $cartItem->is_item_discount_percentage = true;
                        $cartItem->save();
                    });
                    DB::commit();
                    $this->newLine();
                    $this->info('The pricing has been generated for ' . $cartItemsCount . ' cart items.');
                } catch(\Throwable $th) {
                    DB::rollBack();
                    $this->error('Something went wrong, undoing changes.');
                }
            } else {
                $this->info('No cart item needed to generate pricing');
            }
            $this->newLine();
        }
        $this->info('Finished generating pricings.');
    }
}

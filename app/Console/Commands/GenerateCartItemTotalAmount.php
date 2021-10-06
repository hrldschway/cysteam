<?php

namespace App\Console\Commands;

use App\Models\CartItem;
use Illuminate\Console\Command;

class GenerateCartItemTotalAmount extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'generate:cart-item-total-amount';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate total amount for cart items';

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
        $cartItemsCount = CartItem::where('total_amount', 0)->count();

        if (!$cartItemsCount ) {
            $this->info("Congrats, you don't have any work left to do here.");
            return;
        }

        if ($this->confirm('Total Amount will be generated for ' . $cartItemsCount . '.' . PHP_EOL . 'Do you wish to continue?')) {
            if ($cartItemsCount) {
                $this->info('Generating total amount for cart items...');

                try {
                    $this->newLine();

                    $cartItems = CartItem::where('total_amount', 0)->get();

                    foreach ($cartItems as $cartItem) {
                        $cartItem->total_amount = ($cartItem->quantity * $cartItem->price_with_tax) - $cartItem->discount;
            
                        $cartItem->save();
                    }

                    $this->info('Total amount was generated for cart items.');
                } catch (\Throwable $th) {
                    $this->error('Something went wrong, undoing changes.');
                    throw $th;
                }
            } else {
                $this->info('No Total amount needed to generate for cart items.');
            }
            $this->newLine();
            $this->info('Finished generating total amount.');
        }

        

    }
}

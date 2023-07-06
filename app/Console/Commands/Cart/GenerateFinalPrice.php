<?php

namespace App\Console\Commands\Cart;

use App\Helpers\AttributeAccessorHelper;
use App\Models\BookingItem;
use App\Models\CartItem;
use App\Models\ReceiptItem;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class GenerateFinalPrice extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cart:generate-final-price';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate final price for old cart transactions.';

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
        try {
            DB::beginTransaction();
            $this->info('Searching for booking items...');
            $bookingItems = BookingItem::whereNull('final_price')->get();
            if ($bookingItems->count()) {
                $bookingItemsProgressBar = $this->output->createProgressBar($bookingItems->count());
                foreach ($bookingItems as $bookingItem) {
                    $bookingItemDiscount = $bookingItem->discount;
                    if ($bookingItem->is_discount_percentage) {
                        $bookingItemDiscount = $bookingItem->taxed_price_with_markup * ($bookingItem->discount / 100);
                    }
                    $bookingItem->final_price = $bookingItem->taxed_price_with_markup - $bookingItemDiscount;
                    $bookingItem->save();
                    $bookingItemsProgressBar->advance();
                }
                $bookingItemsProgressBar->finish();
                $this->newLine();
                $this->info('Generated final prices for ' . number_format($bookingItems->count()) . ' booking items.');
            } else {
                $this->newLine();
                $this->info('All booking items have final prices.');
            }

            $this->newLine();
            $this->info('Searching for cart items...');
            $cartItems = CartItem::whereNull('final_price')->get();
            if ($cartItems->count()) {
                $cartItemsProgressBar = $this->output->createProgressBar($cartItems->count());
                foreach ($cartItems as $cartItem) {
                    $cartItem->final_price = AttributeAccessorHelper::divnum($cartItem->total_amount, $cartItem->quantity);
                    $cartItem->save();
                    $cartItemsProgressBar->advance();
                }
                $cartItemsProgressBar->finish();
                $this->newLine();
                $this->info('Generated final prices for ' . number_format($cartItems->count()) . ' cart items.');
            } else {
                $this->newLine();
                $this->info('All cart items have final prices.');
            }

            $this->newLine();
            $this->info('Searching for receipt items...');
            $receiptItems = ReceiptItem::whereNull('final_price')->get();
            if ($receiptItems->count()) {
                $receiptItemsProgressBar = $this->output->createProgressBar($receiptItems->count());
                foreach ($receiptItems as $receiptItem) {
                    $receiptItem->final_price = AttributeAccessorHelper::divnum($receiptItem->total_amount, $receiptItem->quantity);
                    $receiptItem->save();
                    $receiptItemsProgressBar->advance();
                }
                $receiptItemsProgressBar->finish();
                $this->newLine();
                $this->info('Generated final prices for ' . number_format($receiptItems->count()) . ' receipt items.');
            } else {
                $this->newLine();
                $this->info('All receipt items have final prices.');
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
        }

        $this->newLine();
        $this->info('Final prices have been generated.');
    }
}

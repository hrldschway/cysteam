<?php

namespace App\Console\Commands;

use App\Models\CartItem;
use App\Models\ReceiptItem;
use App\Traits\ItemCostTrait;
use Illuminate\Console\Command;

class ItemCost extends Command
{
    use ItemCostTrait;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'generate:item-cost';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate item cost for cart items and receipt items.';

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
        $cartItemsCount = CartItem::where('cost', 0)
            ->whereHas('item', function ($query) {
                $query->whereHas('inventories', function ($query) {
                    $query->where('purchase_price', '!=', 0);
                });
            })->count();

        $receiptItemsCount = ReceiptItem::where('cost', 0)
            ->whereHas('item', function ($query) {
                $query->whereHas('inventories', function ($query) {
                    $query->where('purchase_price', '!=', 0);
                });
            })->count();

        if (!$cartItemsCount && !$receiptItemsCount) {
            $this->info("Congrats, you don't have any work left to do here.");
            return;
        }

        if ($this->confirm('Item cost will be generated for ' . $cartItemsCount . ' cart items' . ' and ' . $receiptItemsCount . ' receipt items ' .  '.' . PHP_EOL . 'Do you wish to continue?')) {
            if ($cartItemsCount && $receiptItemsCount) {
                $this->info('Generating item cost for cart items and receipt items...');

                try {
                    $this->newLine();
                    $this->generateItemCost();
                    $this->info('Item cost was generated for cart items and receipt items.');
                } catch (\Throwable $th) {
                    $this->error('Something went wrong, undoing changes.');
                    throw $th;
                }
            } else {
                $this->info('No item cost needed to generate for cart items and receipt items');
            }
            $this->newLine();
            $this->info('Finished generating item cost.');
        }
    }
}

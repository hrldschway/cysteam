<?php

namespace App\Console\Commands;

use App\Models\Cart;
use App\Traits\Receiptable;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class GenerateReceipts extends Command
{
    use Receiptable;
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'generate:receipts-from-existing-carts';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate receipts from existing carts';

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
        $carts = Cart::whereDoesntHave('receipts')->get();

        $cartsCount = count($carts);

        if(!$cartsCount) {
            $this->info("Congrats, you don't have any work left to do here.");
            return;
        }

        if ($this->confirm('Receipts will be generated for ' . $cartsCount . ' carts' .  '.' . PHP_EOL . 'Do you wish to continue?')) {
            
            if($cartsCount) {
                $this->info('Generating receipts for carts.');
                try {
                    DB::beginTransaction();
                    $this->withProgressBar($carts, function($cart) {
                        $this->generateReceipt($cart, true);
                    });

                    DB::commit();

                    $this->newLine();

                    $this->info('The receipts has been generated for ' . $cartsCount . ' cart/s.');
                } catch(\Throwable $th) {
                    DB::rollBack();
                    $this->error('Something went wrong, undoing changes.');
                }
            } else {
                $this->info('No cart needed to generate receipts.');
            }

            $this->newLine();

            $this->info('Finished generating receipts.');
        }
    }
}

<?php

namespace App\Console\Commands;

use App\Enums\CartModule;
use App\Enums\CartState;
use App\Enums\PosState;
use App\Models\Cart;
use App\Traits\ValidatePosCart;
use Illuminate\Console\Command;

class ValidatePosCarts extends Command
{
    use ValidatePosCart;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'validate:pos-carts';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Validation carts from pos application that are queued for validation.';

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
        $carts = Cart::where('module', CartModule::POS_APP)
            ->where('state', CartState::DRAFT)
            ->where('pos_state', PosState::VALIDATION)
            ->get();

        if(count($carts) == 0) {
            $this->info('No cart needed to validate.');
            return;
        }

        $this->withProgressBar($carts, function ($cart) {
            $this->validateCart($cart);
        });

        $this->newLine();
        $this->info('The cart items are ready.');
    }
}

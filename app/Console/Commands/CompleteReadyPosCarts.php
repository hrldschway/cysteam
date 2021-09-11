<?php

namespace App\Console\Commands;

use App\Enums\CartModule;
use App\Enums\PosState;
use App\Models\Cart;
use App\Traits\CompletePosCart;
use Illuminate\Console\Command;

class CompleteReadyPosCarts extends Command
{
    use CompletePosCart;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'pos-app:complete-pos-transactions';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Complete the pos carts that have the pos state as ready.';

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
            ->where('pos_state', PosState::READY)->get();

            if(count($carts) == 0) {
                $this->info('No cart available.');
                return;
            }
    
            $this->withProgressBar($carts, function ($cart) {
                $this->completeCart($cart);
            });
    
            $this->newLine();
            $this->info('The carts are completed.');
    }
}

<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Cart;
use App\Traits\Receiptable;

class CreateCartReceipt extends Command
{

	use Receiptable;
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cart:create-cart-receipt';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create cart receipt';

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
		$input = $this->getInput();

		$cart = Cart::find($input['cart_id']);

		if(!$cart) {
			$this->info("The cart id {$input['cart_id']} is not exist");
			return 0;
		}

		$receipt = $this->generateReceiptFromCart($cart, true);
        $this->info('the receipt has been generated with id: ' . $receipt->id);
        return  "complete";
    }

	private function getInput(): array
    {
        return [
            'cart_id' => $this->ask('What cart id?'),
        ];
    }
}

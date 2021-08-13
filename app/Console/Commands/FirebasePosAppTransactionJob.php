<?php

namespace App\Console\Commands;

use App\Enums\CartModule;
use App\Enums\CartPaymentType;
use App\Enums\PosState;
use App\Models\Cart;
use App\Models\CartItem;
use Illuminate\Console\Command;
use App\Models\Item;
use Illuminate\Support\Facades\Auth;
use Kreait\Firebase\Firestore;

class FirebasePosAppTransactionJob extends Command
{
    // Reference: https://firebase-php.readthedocs.io/en/latest/realtime-database.html
    // https://firebase-php.readthedocs.io/en/stable/cloud-firestore.html
    // https://cloud.google.com/php/grpc#macos
    // https://firebase.google.com/docs/firestore/quickstart#php

    protected $database;
    protected $firestore;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'firebase:get-pos-app-transactions';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Get POS App transactions';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct(Firestore $firestore)
    {
        parent::__construct();

        $this->database = app('firebase.database');

        $this->firestore = $firestore;
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
			$firestoreDatabase = $this->firestore->database();
			$userId = 1;
			$transactions = $firestoreDatabase->collection("sprintydigital/bestlife/counters/$userId/transactions");
			$query = $transactions->where('state', '=', 'pick up');
			// $query = $transactions->where('state', '=', 'completed'); // get documents with pic up state only
			$snapshot = $query->documents();

			foreach ($snapshot as $document) {
				if ($document->exists()) {
          $cart = $document->data();

          // dump($cart['items']);
          // dump('---------');

          // foreach ($cart['items'] as $item) {
          //   dump($item['name']);
          //   dump($item['id']);
          //   dump($item['quantity']);
          //   dump($item['price']);
          // }

          dd($cart);

          dump($cart['payment']);

          // dump('Amount: ' . $cart['payment']['amount']);
          dump($cart['sales']['discounts']);

          $salesDiscount = 0;
          foreach ($cart['sales']['discounts'] as $discount) {
            $salesDiscount += $discount['discount'];
          }

          dump('Discount: ' . $salesDiscount);
          dd('---------');

          dd($cart);

          $newCart = new Cart();
          $newCart->user_id = $userId;

          // $newCart->customer_id = $cart['customer_id'];

          $newCart->customer_id = 2;

          $newCart->payment_type = ucfirst($cart['payment']['payment_type']);

          if ($newCart->payment_type == CartPaymentType::CHEQUE) {
            $newCart->bank = $cart['payment']['bank_name'];
            $newCart->cheque = $cart['payment']['check_number'];
          }

          if ($newCart->payment_type == CartPaymentType::CASH) {
            $newCart->cash = $cart['payment']['cash'];
            $newCart->change = $cart['payment']['change'];
          }

          $newCart->gross_amount = $cart['sales']['gross_amount'];
          $newCart->vat_amount = $cart['sales']['vat_amount'];
          $newCart->total_sales = $cart['sales']['total_amount'];

          // foreach ($cart['sales']['discounts'] as $discount) {
          //   $newCart->discount = $discount['discount'];
          // }

          $newCart->state = ucfirst($cart['state']);
          $newCart->pos_state = PosState::VALIDATION;
          $newCart->module = CartModule::POS_APP;
          // $newCart->save();

          // dd('WTF');

          foreach ($cart['items'] as $item) {
            $cartItem = new CartItem();
            $cartItem->cart_id = $newCart->id;
            $cartItem->item_id = $item['id'];
            $cartItem->quantity = $item['quantity'];
            $cartItem->price = $item['price'];
            // $cartItem->save();
          }

					// Todo: recreate this document to carts and cart_items table

					// mark as completed so this document will not be pick up by this command
					// $cart['state'] = "completed";
					// $itemRef = $firestoreDatabase->collection("sprintydigital/bestlife/counters/$userId/transactions");
					// $itemRef->document($document->id())->set($cart);
				}
			}

			return "Transactions sync to main system";
    }
}

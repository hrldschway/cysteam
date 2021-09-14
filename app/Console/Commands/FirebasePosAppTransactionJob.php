<?php

namespace App\Console\Commands;

use App\Enums\CartModule;
use App\Enums\CartPaymentType;
use App\Enums\PosState;
use App\Enums\CartState;
use App\Models\Cart;
use App\Models\CartItem;
use App\Traits\CheckoutTrait;
use Illuminate\Console\Command;
use Kreait\Firebase\Firestore;
use App\Traits\ValidatePosCart;

class FirebasePosAppTransactionJob extends Command
{
    use ValidatePosCart, CheckoutTrait;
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
    protected $signature = 'firebase:get-pos-transactions';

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
        $userId = 1; // Todo: get counter id
        $transactions = $firestoreDatabase->collection('sprintydigital/' . env('BUSINESS_CODE') . '/counters/$userId/transactions');
        $query = $transactions->where('state', '=', 'pick up'); // get documents with pic up state only
        $snapshot = $query->documents();

        foreach ($snapshot as $document) {
            if ($document->exists()) {
                $cart = $document->data();

                $newCart = new Cart();
                $newCart->user_id = $userId;
                $newCart->customer_id = 2; // Todo: replace with default customer id.

                $salesDiscount = 0;
                foreach ($cart['sales']['discounts'] as $discount) {
                    $salesDiscount += $discount['discount'];
                    $newCart->discount = $salesDiscount;
                    $newCart->sales_discount = $discount['sales_discount'] ?? 0;
                    $newCart->is_sales_discount_percentage = $discount['is_percentage'] ?? 0;
                }

                $newCart->payment_type = ucfirst($cart['payment']['payment_type']);

                if ($newCart->payment_type == CartPaymentType::CHEQUE) {
                    $newCart->bank = $cart['payment']['bank_name'];
                    $newCart->cheque = $cart['payment']['check_number'];
                    $newCart->cash = $cart['payment']['amount'];
                }

                if ($newCart->payment_type == CartPaymentType::CASH) {
                    $newCart->cash = $cart['payment']['amount'];
                    $newCart->change = $cart['payment']['change'];
                }

                $newCart->gross_amount = $cart['sales']['gross_amount']; // Non vatable
                $newCart->vat_amount = $cart['sales']['vat_amount'];
                $newCart->total_sales = $cart['sales']['total_sales'];

                $newCart->state = CartState::DRAFT;
                $newCart->pos_state = PosState::VALIDATION;
                $newCart->module = CartModule::POS_APP;
                $newCart->save();

                foreach ($cart['items'] as $item) {
                    $cartItem = new CartItem();
                    $cartItem->cart_id = $newCart->id;
                    $cartItem->item_id = $item['id'];
                    $cartItem->quantity = $item['quantity']; // 10 - 5
                    $cartItem->price = $item['price'];
                    $cartItem->item_discount = $item['item_discount']; // Todo: based on percentage or fixed
                    $cartItem->is_item_discount_percentage = 0;
                    $cartItem->discount = $item['item_discount']; // Todo: Computed discount
                    $cartItem->save();
                        
                    // Todo: Check for floating
                    // - Check cart item inventory quantity. Count yung item inventory ($item->inventories->count()), If not enough, get quantity difference and create inventory based on cart item quantity difference. Floating inventory created.
                    // Create cart item inventory

                    // Kunin saang galing yung inventory na nag exist and then create cart item inventory
                    $this->checkInventory($cartItem);
                }

                // Check for floating inventory
                $this->validateCart($newCart);

                // mark as completed so this document will not be pick up by this command
                // $cart['state'] = CartState::COMPLETED;
                // $itemRef = $firestoreDatabase->collection('sprintydigital/' . env('BUSINESS_CODE') . '/counters/' . $userId . '/transactions');
                // $itemRef->document($document->id())->set($cart);
            }
        }

        return "Transactions sync to main system";
    }
}

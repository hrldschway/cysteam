<?php

namespace App\Services\Payments;

use App\Enums\PaymentType;
use App\Models\Cart;
use App\Models\Payment;
use App\Models\Collection;
use App\Models\CollectionTransaction;
use App\Models\Customer;

class PaymentService
{
  public function processCreditCollection(array $firestoreCart, Cart $cart): void
  {
    if ($customer = Customer::find($cart->customer_id)) {
      $collection = Collection::firstOrCreate([
        'customer_id' => $customer->id
      ]);

      $collectionTransaction = CollectionTransaction::where('collection_id', $collection->id)
        ->where('source_type', Cart::class)->where('source_id', $cart->id)->first();

      // Todo: Install PECL intl PHP extension to generate number amount to words.
      // $numberToWords = new NumberFormatter("en", NumberFormatter::SPELLOUT);
      // $numberToWords->setTextAttribute(NumberFormatter::DEFAULT_RULESET, "%spellout-numbering-verbose");
      // $amountToWords = $numberToWords->format(floatval($firestoreCart['payment']['partial_amount']));
      // $amountToWords .= ($firestoreCart['payment']['partial_amount'] > 1) ? ' pesos' : ' peso';

      if ($collectionTransaction && isset($firestoreCart['payment']['partial_amount']) && $firestoreCart['payment']['partial_amount'] > 0) {
        $payment = new Payment([
          'customer_id' => $cart->customer_id,
          'user_id' => $cart->user_id,
          'collection_transaction_id' => $collectionTransaction->id,
          'amount' => floatval($firestoreCart['payment']['partial_amount'] ?? 0),
          'amount_to_words' => floatval($firestoreCart['payment']['partial_amount'] ?? 0),
          'payment_for' => 'partial payment',
          'payment_type' => PaymentType::CASH(),
          'date' => date('Y-m-d', isset($firestoreCart['receipt_date']) ? strtotime($firestoreCart['receipt_date']) : strtotime(now())),
        ]);
        $payment->save();
      }
    }
  }
}

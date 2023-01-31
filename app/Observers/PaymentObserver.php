<?php declare(strict_types = 1);

namespace App\Observers;

use Illuminate\Database\Eloquent\Builder;
use App\Models\Payment;
use App\Traits\CollectionTrait;
use App\Enums\CollectionTransactionType;

class PaymentObserver
{
    use CollectionTrait;

    public function created(Payment $payment)
    {
        // if ($payment->customer) {
        //     $this->collectionTransaction($payment, $payment->customer, CollectionTransactionType::PAYMENT(), $payment->amount);
        // }
    }
}

<?php declare(strict_types = 1);

namespace App\Observers;

use App\Models\Receipt;

class ReceiptObserver
{
    public function created(Receipt $receipt)
    {
        $receipt->receipt_date = $receipt->cart->receipt_date;
        $receipt->save();
    }
}

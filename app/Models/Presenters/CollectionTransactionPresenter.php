<?php

namespace App\Models\Presenters;

use App\Enums\CollectionTransactionType;

trait CollectionTransactionPresenter
{
    public function getIsPaymentAttribute(): bool
    {
        return $this->type == CollectionTransactionType::PAYMENT;
    }

    public function getIsCancelledAttribute(): bool
    {
        return $this->type == CollectionTransactionType::CANCEL;
    }
}

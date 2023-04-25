<?php

namespace App\Models\Presenters;

use App\Enums\CollectionTransactionType;

trait CollectionTransactionPresenter
{
    public function getIsCancelledAttribute(): bool
    {
        return $this->type == CollectionTransactionType::CANCEL;
    }
}

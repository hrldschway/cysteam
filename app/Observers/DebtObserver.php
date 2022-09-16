<?php declare(strict_types = 1);

namespace App\Observers;

use Illuminate\Database\Eloquent\Builder;
use App\Models\Debt;
use App\Traits\CollectionTrait;
use App\Enums\CollectionTransactionType;

class DebtObserver
{
    // use CollectionTrait;

    // public function created(Debt $debt)
    // {
    //     if ($debt->customer) {
    //         $this->collectionTransaction($debt, $debt->customer, CollectionTransactionType::ADD(), $debt->amount_due, $debt->due_date_at);
    //     }
    // }
}

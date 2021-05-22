<?php declare(strict_types = 1);

namespace App\Observers;

use Illuminate\Database\Eloquent\Builder;
use App\Models\AdjustmentRequestItem;
use App\Models\Wallet;
use App\Traits\WalletTrait;
use App\Enums\WalletTransactionType;

class AdjustmentRequestItemObserver
{
    use WalletTrait;
    public function created(AdjustmentRequestItem $adjustmentRequestItem)
    {
        $this->transaction($adjustmentRequestItem, $adjustmentRequestItem->adjustmentRequest->adjustment->partner, WalletTransactionType::FUND(), $adjustmentRequestItem->amount_difference);
    }
}

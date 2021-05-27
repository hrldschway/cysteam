<?php declare(strict_types = 1);

namespace App\Observers;

use Illuminate\Database\Eloquent\Builder;
use App\Models\AdjustmentRequestItem;
use App\Models\Wallet;
use App\Traits\WalletTrait;
use App\Enums\WalletTransactionType;
use App\Enums\DocumentType;

class AdjustmentRequestItemObserver
{
    use WalletTrait;
    public function created(AdjustmentRequestItem $adjustmentRequestItem)
    {
        if ($adjustmentRequestItem->adjustmentRequest->document_type ==  DocumentType::CREDIT()) {
            $this->transaction($adjustmentRequestItem, $adjustmentRequestItem->adjustmentRequest->adjustment->partner, WalletTransactionType::FUND(), $adjustmentRequestItem->amount_difference);
        }
    }
}

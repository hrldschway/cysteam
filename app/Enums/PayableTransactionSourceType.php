<?php

namespace App\Enums;

use App\Models\Disbursement;
use App\Models\Expense;
use App\Models\PurchaseOrder;
use BenSampo\Enum\Enum;

/**
 * @method static static DISBURSEMENT()
 * @method static static EXPENSE()
 * @method static static PURCHASE_ORDER()
 */
final class PayableTransactionSourceType extends Enum
{
    const DISBURSEMENT   = Disbursement::class;
    const EXPENSE        = Expense::class;
    const PURCHASE_ORDER = PurchaseOrder::class;
}

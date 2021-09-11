<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static ADD()
 * @method static static CANCEL()
 * @method static static CREDIT_ADJUSTMENT()
 * @method static static DEBIT_ADJUSTMENT()
 * @method static static PAYMENT()
 */
final class CollectionTransactionType extends Enum
{
    const ADD                = 'add';
    const CANCEL             = 'cancel';
    const CREDIT_ADJUSTMENT  = 'credit_adjustment';
    const DEBIT_ADJUSTMENT   = 'debit_adjustment';
    const PAYMENT            = 'payment';
}

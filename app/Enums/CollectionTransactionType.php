<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static ADD()
 * @method static static ADJUSTMENT()
 * @method static static CANCEL()
 * @method static static PAYMENT()
 */
final class CollectionTransactionType extends Enum
{
    const ADD          = 'add';
    const ADJUSTMENT   = 'adjustment';
    const CANCEL       = 'cancel';
    const PAYMENT      = 'payment';
}

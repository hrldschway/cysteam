<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static ADD()
 * @method static static CANCEL()
 * @method static static PAYMENT()
 */
final class CollectionTransactionType extends Enum
{
    const ADD     = 'add';
    const CANCEL  = 'cancel';
    const PAYMENT = 'payment';
}

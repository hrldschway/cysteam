<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static ADD()
 * @method static static PAYMENT()
 */
final class CollectionTransactionType extends Enum
{
    const ADD = 'add';
    const PAYMENT = 'payment';
}

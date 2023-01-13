<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static OptionOne()
 * @method static static OptionTwo()
 * @method static static OptionThree()
 */
final class CollectionPaymentStatus extends Enum
{
    const FULLY_PAID = 'Fully Paid';
    const PARTIALLY_PAID = 'Partially Paid';
    const UNPAID = 'Unpaid';
}

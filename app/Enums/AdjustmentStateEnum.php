<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static ADJUSTMENT_PRICE()
 * @method static static BAD_ORDER()
 */
final class AdjustmentStateEnum extends Enum
{
    const ADJUSTMENT_PRICE = 'Adjustment Price';
    const BAD_ORDER        = 'Bad Order';
}

<?php

namespace App\Enums;

use App\Models\BadOrder;
use App\Models\Refund;
use BenSampo\Enum\Enum;

/**
 * @method static static BAD_ORDER()
 * @method static static REFUND()
 */
final class ItemAdjustmentType extends Enum
{
    const BAD_ORDER = BadOrder::class;
    const REFUND    = Refund::class;
}

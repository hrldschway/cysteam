<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static WHOLESALE()
 * @method static static RETAIL()
 * @method static static OptionThree()
 */
final class TradeType extends Enum
{
    const WHOLESALE =   "Wholesale";
    const RETAIL =   "Retail";
}

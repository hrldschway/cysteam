<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static HOURLY()
 * @method static static FIXED()
 * @method static static DAILY()
 */
final class PayType extends Enum
{
    const HOURLY =   "Hourly";
    const FIXED =   "Fixed";
    const DAILY = "Daily";
}

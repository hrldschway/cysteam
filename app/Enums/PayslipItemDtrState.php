<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static PRESENT()
 * @method static static ABSENT()
 * @method static static HALF_DAY()
 * @method static static PAID_LEAVE()
 * @method static static OFF()
 */
final class PayslipItemDtrState extends Enum
{
    const PRESENT    = "Present";
    const ABSENT     = "Absent";
    const HALF_DAY   = "Half Day";
    const PAID_LEAVE = "Paid Leave";
    const OFF        = "Off";
}
